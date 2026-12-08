<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDepartmentRequest;
use App\Http\Requests\Admin\UpdateDepartmentRequest;
use App\Models\Hr\Department;
use App\Models\User;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Department::class);

        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $query = Department::query()->with('head')->withCount(['employees', 'designations']);

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', '%'.$search.'%')
                    ->orWhere('code', 'like', '%'.$search.'%');
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        return view('admin.departments.index', [
            'departments' => $query->orderBy('name')->paginate(15)->withQueryString(),
            'search' => $search,
            'activeStatus' => $status,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Department::class);

        return view('admin.departments.form', [
            'department' => new Department(['is_active' => true]),
            'users' => User::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $department = Department::create($data);

        AuditLogger::log(
            action: 'created',
            auditable: $department,
            summary: "Created department {$department->name} ({$department->code})",
            newValues: $department->only(['name', 'code', 'is_active'])
        );

        return redirect()
            ->route('admin.departments')
            ->with('status', "Department {$department->name} created.");
    }

    public function edit(Department $department): View
    {
        Gate::authorize('update', $department);

        return view('admin.departments.form', [
            'department' => $department,
            'users' => User::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $old = $department->only(['name', 'code', 'head_user_id', 'is_active']);

        $department->update($data);

        AuditLogger::log(
            action: 'updated',
            auditable: $department,
            summary: "Updated department {$department->name}",
            oldValues: $old,
            newValues: $department->only(['name', 'code', 'head_user_id', 'is_active'])
        );

        return redirect()
            ->route('admin.departments')
            ->with('status', "Department {$department->name} updated.");
    }

    public function destroy(Department $department): RedirectResponse
    {
        Gate::authorize('delete', $department);

        if ($department->employees()->exists()) {
            return back()->with('alert', "Cannot delete department {$department->name} because employees are assigned to it.");
        }

        $name = $department->name;
        AuditLogger::log(
            action: 'deleted',
            auditable: $department,
            summary: "Deleted department {$name}",
            oldValues: $department->only(['name', 'code'])
        );

        $department->delete();

        return redirect()
            ->route('admin.departments')
            ->with('status', "Department {$name} deleted.");
    }
}
