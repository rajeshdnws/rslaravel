<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Models\Security\Permission;
use App\Models\Security\Role;
use App\Models\User;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Role::class);

        $search = $request->string('q')->trim()->toString();

        $query = Role::query()->withCount(['users', 'permissions']);
        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', '%'.$search.'%')
                    ->orWhere('slug', 'like', '%'.$search.'%');
            });
        }

        return view('admin.roles.index', [
            'roles' => $query->orderBy('name')->paginate(15)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Role::class);

        return view('admin.roles.form', [
            'role' => new Role(['can_access_admin' => true]),
            'permissionGroups' => Permission::orderBy('module')->orderBy('name')->get()->groupBy('module'),
            'assignedPermissionIds' => [],
        ]);
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $permissionIds = $data['permissions'] ?? [];
        $this->ensureNoPermissionEscalation($request->user(), $permissionIds);

        $role = DB::transaction(function () use ($request, $data, $permissionIds): Role {
            $role = Role::create([
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'] ?? null,
                'can_access_admin' => $request->boolean('can_access_admin', true),
                'is_system' => false,
            ]);

            $role->permissions()->sync($permissionIds);

            AuditLogger::log(
                action: 'created',
                auditable: $role,
                summary: "Created role {$role->name} with ".count($permissionIds).' permissions',
                newValues: ['name' => $role->name, 'slug' => $role->slug, 'permission_ids' => $permissionIds]
            );

            return $role;
        });

        return redirect()
            ->route('admin.roles')
            ->with('status', "Role {$role->name} created.");
    }

    public function edit(Role $role): View
    {
        Gate::authorize('update', $role);

        $role->load('permissions');

        return view('admin.roles.form', [
            'role' => $role,
            'permissionGroups' => Permission::orderBy('module')->orderBy('name')->get()->groupBy('module'),
            'assignedPermissionIds' => $role->permissions->pluck('id')->all(),
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $data = $request->validated();
        $permissionIds = $data['permissions'] ?? [];
        $this->ensureNoPermissionEscalation($request->user(), $permissionIds);
        $oldPerms = $role->permissions()->pluck('permissions.id')->all();

        DB::transaction(function () use ($request, $role, $data, $oldPerms, $permissionIds): void {
            $role->update([
                'name' => $data['name'],
                'slug' => $role->is_system ? $role->slug : $data['slug'],
                'description' => $data['description'] ?? null,
                'can_access_admin' => $role->slug === 'super-admin' ? true : $request->boolean('can_access_admin'),
            ]);

            $role->permissions()->sync($permissionIds);

            AuditLogger::log(
                action: 'updated',
                auditable: $role,
                summary: "Updated role {$role->name} permissions",
                oldValues: ['permission_ids' => $oldPerms],
                newValues: ['permission_ids' => $permissionIds, 'can_access_admin' => $role->can_access_admin]
            );
        });

        return redirect()
            ->route('admin.roles')
            ->with('status', "Role {$role->name} updated.");
    }

    public function destroy(Role $role): RedirectResponse
    {
        Gate::authorize('delete', $role);
        abort_if($role->is_system, 403, 'System roles cannot be deleted.');

        if ($role->users()->exists()) {
            return back()->with('alert', "Cannot delete role {$role->name} because users are currently assigned to it.");
        }

        $name = $role->name;
        AuditLogger::log(
            action: 'deleted',
            auditable: $role,
            summary: "Deleted role {$name}",
            oldValues: $role->only(['name', 'slug'])
        );

        $role->delete();

        return redirect()
            ->route('admin.roles')
            ->with('status', "Role {$name} deleted.");
    }

    /**
     * @param  array<int, int|string>  $permissionIds
     */
    private function ensureNoPermissionEscalation(User $actor, array $permissionIds): void
    {
        if ($actor->isSuperAdmin() || $permissionIds === []) {
            return;
        }

        $slugs = Permission::whereIn('id', $permissionIds)->pluck('slug');
        foreach ($slugs as $slug) {
            if (! $actor->hasPermission($slug)) {
                abort(403, "Cannot grant permission '{$slug}' that your own role does not possess.");
            }
        }
    }
}
