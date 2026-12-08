<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDesignationRequest;
use App\Http\Requests\Admin\UpdateDesignationRequest;
use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DesignationController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Designation::class);

        $search = $request->string('q')->trim()->toString();
        $departmentId = $request->integer('department_id') ?: null;
        $status = $request->string('status')->trim()->toString();

        $query = Designation::query()->with('department')->withCount('employees');

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', '%'.$search.'%')
                    ->orWhere('code', 'like', '%'.$search.'%')
                    ->orWhere('level', 'like', '%'.$search.'%');
            });
        }

        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        return view('admin.designations.index', [
            'designations' => $query->orderBy('name')->paginate(15)->withQueryString(),
            'departments' => Department::orderBy('name')->get(),
            'search' => $search,
            'departmentId' => $departmentId,
            'activeStatus' => $status,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Designation::class);

        return view('admin.designations.form', [
            'designation' => new Designation(['is_active' => true]),
            'departments' => Department::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreDesignationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $designation = Designation::create($data);

        AuditLogger::log(
            action: 'created',
            auditable: $designation,
            summary: "Created designation {$designation->name} ({$designation->code})",
            newValues: $designation->only(['name', 'code', 'level', 'department_id', 'is_active'])
        );

        return redirect()
            ->route('admin.designations')
            ->with('status', "Designation {$designation->name} created.");
    }

    public function edit(Designation $designation): View
    {
        Gate::authorize('update', $designation);

        return view('admin.designations.form', [
            'designation' => $designation,
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateDesignationRequest $request, Designation $designation): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $old = $designation->only(['name', 'code', 'level', 'department_id', 'is_active']);

        $designation->update($data);

        AuditLogger::log(
            action: 'updated',
            auditable: $designation,
            summary: "Updated designation {$designation->name}",
            oldValues: $old,
            newValues: $designation->only(['name', 'code', 'level', 'department_id', 'is_active'])
        );

        return redirect()
            ->route('admin.designations')
            ->with('status', "Designation {$designation->name} updated.");
    }

    public function destroy(Designation $designation): RedirectResponse
    {
        Gate::authorize('delete', $designation);

        if ($designation->employees()->exists()) {
            return back()->with('alert', "Cannot delete designation {$designation->name} because employees are assigned to it.");
        }

        $name = $designation->name;
        AuditLogger::log(
            action: 'deleted',
            auditable: $designation,
            summary: "Deleted designation {$name}",
            oldValues: $designation->only(['name', 'code'])
        );

        $designation->delete();

        return redirect()
            ->route('admin.designations')
            ->with('status', "Designation {$name} deleted.");
    }
}
