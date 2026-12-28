<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Security\Role;
use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminResourceController extends Controller
{
    public function index(Request $request, string $resource)
    {
        $section = $this->section($resource);
        $query = $section['model']::query();

        if ($resource === 'posts') {
            $query->with('category');
        } elseif ($resource === 'users') {
            $query->with('erpRole');
        }

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where(function ($builder) use ($section, $search): void {
                foreach ($section['search'] as $column) {
                    $builder->orWhere($column, 'like', '%'.$search.'%');
                }
            });
        }

        foreach ($section['fields'] as $field) {
            if (isset($field['type']) && $field['type'] === 'select' && $request->filled($field['name'])) {
                $query->where($field['name'], $request->input($field['name']));
            }
        }

        $companySettings = $resource === 'settings'
            ? SiteSetting::query()
                ->whereIn('key', ['site_name', 'company_cin', 'company_gstin', 'company_pan', 'contact_email', 'phone', 'office_address'])
                ->pluck('value', 'key')
                ->all()
            : [];

        return view('admin.resource', [
            'slug' => $resource,
            'section' => $section,
            'records' => $query->latest()->paginate(12)->withQueryString(),
            'companySettings' => $companySettings,
        ]);
    }

    public function saveCompanySettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['nullable', 'string', 'max:160'],
            'company_cin' => ['nullable', 'string', 'max:40', 'regex:/^[A-Za-z0-9\-\/\s]{5,40}$/'],
            'company_gstin' => ['nullable', 'string', 'max:40', 'regex:/^[A-Za-z0-9]{10,20}$/'],
            'company_pan' => ['nullable', 'string', 'max:20', 'regex:/^[A-Za-z0-9]{5,20}$/'],
            'contact_email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'office_address' => ['nullable', 'string', 'max:1000'],
        ], [
            'company_cin.regex' => 'Enter a valid CIN number (letters and digits only, 5–40 characters).',
            'company_gstin.regex' => 'Enter a valid GSTIN number (alphanumeric, 10–20 characters without spaces).',
            'company_pan.regex' => 'Enter a valid PAN number (alphanumeric, 5–20 characters).',
        ]);

        $map = [
            'site_name' => ['area' => 'identity', 'upper' => false],
            'company_cin' => ['area' => 'identity', 'upper' => true],
            'company_gstin' => ['area' => 'identity', 'upper' => true],
            'company_pan' => ['area' => 'identity', 'upper' => true],
            'contact_email' => ['area' => 'contact', 'upper' => false],
            'phone' => ['area' => 'contact', 'upper' => false],
            'office_address' => ['area' => 'contact', 'upper' => false],
        ];

        foreach ($map as $key => $meta) {
            $value = trim((string) ($validated[$key] ?? ''));
            if ($meta['upper'] && $value !== '') {
                $value = strtoupper($value);
            }

            if ($value === '') {
                SiteSetting::where('key', $key)->delete();
                continue;
            }

            SiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'area' => $meta['area'],
                    'status' => 'active',
                ]
            );
        }

        SiteSetting::clearFrontendCache();

        return redirect()
            ->route('admin.settings')
            ->with('status', 'Global company, CIN & GSTIN settings updated.');
    }

    public function create(string $resource)
    {
        $section = $this->section($resource);

        return view('admin.form', [
            'slug' => $resource,
            'section' => $section,
            'record' => new $section['model'],
            'categories' => Category::orderBy('name')->get(),
            'erpRoles' => Role::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, string $resource)
    {
        $section = $this->section($resource);
        $data = $this->validated($request, $resource, $section);

        foreach ($section['fields'] as $field) {
            $name = $field['name'];
            $type = $field['type'] ?? 'text';

            if (($type === 'file' || $type === 'image') && $request->hasFile($name)) {
                $data[$name] = $this->storeUploadedPortfolioAsset($request->file($name));
            }
        }

        if ($resource === 'users') {
            $data = $this->guardUserRoleAssignment($request, $data);
            $data['password'] = Hash::make($data['password']);
        }

        $section['model']::create($data);

        return redirect()->route('admin.'.$resource)->with('status', $section['title'].' saved.');
    }

    public function edit(string|int $id, string $resource)
    {
        $section = $this->section($resource);

        return view('admin.form', [
            'slug' => $resource,
            'section' => $section,
            'record' => $section['model']::findOrFail($id),
            'categories' => Category::orderBy('name')->get(),
            'erpRoles' => Role::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, string|int $id, string $resource)
    {
        $section = $this->section($resource);
        /** @var Model $record */
        $record = $section['model']::findOrFail($id);
        $data = $this->validated($request, $resource, $section, $record);

        foreach ($section['fields'] as $field) {
            $name = $field['name'];
            $type = $field['type'] ?? 'text';

            if (($type === 'file' || $type === 'image') && $request->hasFile($name)) {
                $data[$name] = $this->storeUploadedPortfolioAsset($request->file($name));
            }
        }

        if ($resource === 'users') {
            $data = $this->guardUserRoleAssignment($request, $data);
            if (($data['password'] ?? null) !== null) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }
        }

        $record->update($data);

        return redirect()->route('admin.'.$resource)->with('status', $section['title'].' updated.');
    }

    public function destroy(string|int $id, string $resource)
    {
        $section = $this->section($resource);
        $section['model']::findOrFail($id)->delete();

        return redirect()->route('admin.'.$resource)->with('status', $section['title'].' deleted.');
    }

    private function section(string $resource): array
    {
        abort_unless(array_key_exists($resource, config('admin.resources')), 404);

        return config('admin.resources')[$resource];
    }

    private function validated(Request $request, string $resource, array $section, ?Model $record = null): array
    {
        $rules = [];

        foreach ($section['fields'] as $field) {
            $name = $field['name'];
            $fieldRules = [];
            $type = $field['type'] ?? 'text';
            $fieldRules[] = ($field['required'] ?? false) && ! ($resource === 'users' && $name === 'password' && $record) ? 'required' : 'nullable';

            if ($type === 'email') {
                $fieldRules[] = 'email';
            }

            if ($type === 'category') {
                $fieldRules[] = 'exists:categories,id';
            } elseif ($type === 'erp_role') {
                $fieldRules[] = 'integer';
                $fieldRules[] = 'exists:roles,id';
            } elseif ($type === 'datetime-local') {
                $fieldRules[] = 'date';
            } elseif ($type === 'file' || $type === 'image') {
                $fieldRules[] = 'file';
                $fieldRules[] = 'image';
                $fieldRules[] = 'max:2048';
            } else {
                $fieldRules[] = 'string';
            }

            if (in_array($name, ['slug', 'email', 'url', 'key'], true)) {
                $table = (new $section['model'])->getTable();
                $fieldRules[] = Rule::unique($table, $name)->ignore($record?->getKey());
            }

            if ($name === 'password') {
                $fieldRules = [$record ? 'nullable' : 'required', 'string', 'min:8'];
            }

            $rules[$name] = $fieldRules;
        }

        return $request->validate($rules);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function guardUserRoleAssignment(Request $request, array $data): array
    {
        $actor = $request->user();

        if (! empty($data['role_id'])) {
            $erpRole = Role::with('permissions')->find((int) $data['role_id']);
            if ($erpRole) {
                if ($erpRole->slug === 'super-admin' && ! $actor->isSuperAdmin()) {
                    abort(403, 'Only Super Admin can assign the Super Admin role.');
                }

                $data['role'] = $erpRole->slug === 'super-admin' ? 'administrator' : 'staff';
            }
        } elseif (($data['role'] ?? null) === 'administrator' && ! $actor->isSuperAdmin()) {
            abort(403, 'Only Super Admin can assign administrator privileges.');
        }

        return $data;
    }

    private function storeUploadedPortfolioAsset($file): string
    {
        $directory = public_path('site-assets/portfolio');

        if (! is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = time().'-'.Str::slug($originalName ?: 'portfolio').'.'.$extension;

        $file->move($directory, $filename);

        return 'portfolio/'.$filename;
    }
}
