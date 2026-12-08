<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEmployeeDocumentRequest;
use App\Http\Requests\Admin\StoreEmployeeRequest;
use App\Http\Requests\Admin\UpdateEmployeeRequest;
use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\Employee;
use App\Models\Hr\EmployeeDocument;
use App\Models\Security\Role;
use App\Models\User;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Employee::class);

        $user = $request->user();
        $search = $request->string('q')->trim()->toString();
        $departmentId = $request->integer('department_id') ?: null;
        $designationId = $request->integer('designation_id') ?: null;
        $type = $request->string('employment_type')->trim()->toString();
        $status = $request->string('employment_status')->trim()->toString();

        $query = Employee::query()->with(['department', 'designation', 'reportingManager', 'user.erpRole']);

        // Employees without directory-wide permission can only view their own linked profile
        if (! $user->hasPermission('employees.view')) {
            $query->where('user_id', $user->id);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('employee_code', 'like', '%'.$search.'%')
                    ->orWhere('first_name', 'like', '%'.$search.'%')
                    ->orWhere('last_name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%');
            });
        }

        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        if ($designationId) {
            $query->where('designation_id', $designationId);
        }

        if ($type !== '' && array_key_exists($type, Employee::EMPLOYMENT_TYPES)) {
            $query->where('employment_type', $type);
        } else {
            $type = '';
        }

        if ($status !== '' && array_key_exists($status, Employee::EMPLOYMENT_STATUSES)) {
            $query->where('employment_status', $status);
        } else {
            $status = '';
        }

        $employees = $query->orderByDesc('id')->paginate(15)->withQueryString();

        $canViewDirectory = $user->hasPermission('employees.view');

        return view('admin.employees.index', [
            'employees' => $employees,
            'departments' => $canViewDirectory ? Department::orderBy('name')->get() : collect(),
            'designations' => $canViewDirectory ? Designation::orderBy('name')->get() : collect(),
            'search' => $search,
            'departmentId' => $departmentId,
            'designationId' => $designationId,
            'activeType' => $type,
            'activeStatus' => $status,
            'canViewDirectory' => $canViewDirectory,
        ]);
    }

    public function myProfile(Request $request): View|RedirectResponse
    {
        $employee = Employee::where('user_id', $request->user()->id)->first();

        if (! $employee) {
            return redirect()
                ->route('admin.dashboard')
                ->with('alert', 'No employee profile is linked to your user account yet.');
        }

        return redirect()->route('admin.employees.show', $employee);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Employee::class);

        $employee = new Employee([
            'employee_code' => Employee::generateNextCode(),
            'joining_date' => now()->toDateString(),
            'employment_type' => 'full_time',
            'employment_status' => 'active',
        ]);

        return view('admin.employees.form', [
            'employee' => $employee,
            'departments' => Department::where('is_active', true)->orderBy('name')->get(),
            'designations' => Designation::with('department:id,code')->where('is_active', true)->orderBy('name')->get(),
            'managers' => Employee::orderBy('first_name')->get(),
            'availableUsers' => User::whereDoesntHave('employee')->orderBy('name')->get(),
            'roles' => Role::orderBy('name')->get(),
            'canEditFinancial' => $request->user()->can('editFinancial', Employee::class),
            'canLinkUser' => $request->user()->hasPermission('employees.link_user'),
        ]);
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $actor = $request->user();

        if (! $actor->can('editFinancial', Employee::class)) {
            foreach (Employee::FINANCIAL_FIELDS as $field) {
                unset($validated[$field]);
            }
        }

        $createdCredentials = null;

        $employee = DB::transaction(function () use ($request, $validated, $actor, &$createdCredentials): Employee {
            $userId = null;

            if ($actor->hasPermission('employees.link_user')) {
                if (! empty($validated['create_user_account'])) {
                    $defaultRole = ! empty($validated['user_role_id'])
                        ? Role::with('permissions')->find($validated['user_role_id'])
                        : Role::with('permissions')->where('slug', 'employee')->first();

                    if ($defaultRole && ! $this->canActorAssignRole($actor, $defaultRole)) {
                        abort(403, 'You cannot assign a role with higher privileges than your own.');
                    }

                    $defaultEmployeePassword = (string) config('admin.default_employee_password', 'Welcome@123');
                    $plainPassword = ! empty($validated['user_password'])
                        ? (string) $validated['user_password']
                        : (! empty($validated['use_default_password']) ? $defaultEmployeePassword : Str::password(12));

                    $newUser = User::create([
                        'name' => trim($validated['first_name'].' '.$validated['last_name']),
                        'email' => $validated['email'],
                        'password' => Hash::make($plainPassword),
                        'role' => ($actor->isSuperAdmin() && $defaultRole?->slug === 'super-admin') ? 'administrator' : 'staff',
                        'role_id' => $defaultRole?->id,
                        'status' => 'active',
                    ]);
                    $userId = $newUser->id;
                    $createdCredentials = [
                        'email' => $newUser->email,
                        'password' => $plainPassword,
                    ];
                } elseif (! empty($validated['user_id'])) {
                    $candidate = User::with('erpRole')->find((int) $validated['user_id']);
                    if ($candidate && $candidate->isSuperAdmin() && ! $actor->isSuperAdmin()) {
                        abort(403, 'Only Super Admin can link an administrator account.');
                    }
                    $userId = (int) $validated['user_id'];
                }
            }

            $photoPath = null;
            if ($request->hasFile('profile_photo')) {
                $photoPath = $request->file('profile_photo')->store('employee-photos', 'local');
            }

            unset(
                $validated['profile_photo'],
                $validated['create_user_account'],
                $validated['user_role_id'],
                $validated['user_password'],
                $validated['use_default_password']
            );

            $validated['user_id'] = $userId;
            $validated['profile_photo_path'] = $photoPath;
            $validated['created_by'] = $actor->id;

            $employee = Employee::create($validated);

            AuditLogger::log(
                action: 'created',
                auditable: $employee,
                summary: "Created employee {$employee->employee_code} ({$employee->fullName()})",
                newValues: $employee->only(['employee_code', 'first_name', 'last_name', 'email', 'department_id', 'designation_id', 'employment_status', 'user_id'])
            );

            return $employee;
        });

        $redirect = redirect()
            ->route('admin.employees.show', $employee)
            ->with('status', "Employee {$employee->employee_code} created.");

        if ($createdCredentials) {
            $redirect->with('created_credentials', $createdCredentials);
        }

        return $redirect;
    }

    public function show(Request $request, Employee $employee): View
    {
        Gate::authorize('view', $employee);

        $user = $request->user();
        $tab = $request->string('tab', 'overview')->toString();
        $allowedTabs = ['overview', 'personal', 'employment', 'documents', 'history'];
        if (! in_array($tab, $allowedTabs, true)) {
            $tab = 'overview';
        }

        $employee->load([
            'department',
            'designation',
            'reportingManager',
            'subordinates.designation',
            'user.erpRole',
            'documents.uploader',
            'auditLogs.user',
        ]);

        $canViewFinancial = $user->can('viewFinancial', $employee);
        $visibleDocuments = $employee->documents->filter(
            fn (EmployeeDocument $doc): bool => $user->can('viewDocument', [$employee, $doc])
        );

        return view('admin.employees.show', [
            'employee' => $employee,
            'activeTab' => $tab,
            'canViewFinancial' => $canViewFinancial,
            'canManageDocuments' => $user->can('manageDocuments', $employee),
            'canUpdateStatus' => $user->can('updateStatus', $employee),
            'canLinkUser' => $user->can('linkUser', $employee),
            'canViewHistory' => $user->can('viewHistory', $employee),
            'visibleDocuments' => $visibleDocuments,
            'availableUsers' => $user->can('linkUser', $employee)
                ? User::whereDoesntHave('employee')->orWhere('id', $employee->user_id)->orderBy('name')->get()
                : collect(),
            'roles' => $user->can('linkUser', $employee) ? Role::orderBy('name')->get() : collect(),
        ]);
    }

    public function edit(Request $request, Employee $employee): View
    {
        Gate::authorize('update', $employee);

        return view('admin.employees.form', [
            'employee' => $employee,
            'departments' => Department::orderBy('name')->get(),
            'designations' => Designation::with('department:id,code')->orderBy('name')->get(),
            'managers' => Employee::where('id', '!=', $employee->id)->orderBy('first_name')->get(),
            'availableUsers' => User::whereDoesntHave('employee')->orWhere('id', $employee->user_id)->orderBy('name')->get(),
            'roles' => Role::orderBy('name')->get(),
            'canEditFinancial' => $request->user()->can('editFinancial', $employee),
            'canEditEmployment' => $request->user()->can('editEmployment', $employee),
            'canLinkUser' => $request->user()->can('linkUser', $employee),
        ]);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validated();
        $actor = $request->user();

        if (! $actor->can('editFinancial', $employee)) {
            foreach (Employee::FINANCIAL_FIELDS as $field) {
                unset($validated[$field]);
            }
        }

        if (! $actor->hasPermission('employees.link_user')) {
            unset($validated['user_id']);
        }

        if (! $actor->can('editEmployment', $employee)) {
            unset(
                $validated['employee_code'],
                $validated['email'],
                $validated['joining_date'],
                $validated['department_id'],
                $validated['designation_id'],
                $validated['reporting_manager_id'],
                $validated['employment_type'],
                $validated['employment_status'],
                $validated['notes']
            );
        }

        if ($request->hasFile('profile_photo')) {
            if ($employee->profile_photo_path) {
                Storage::disk('local')->delete($employee->profile_photo_path);
            }
            $validated['profile_photo_path'] = $request->file('profile_photo')->store('employee-photos', 'local');
        }
        unset($validated['profile_photo']);

        $oldValues = $employee->only(array_keys($validated));
        $employee->update($validated);
        $newValues = $employee->only(array_keys($validated));

        $changedOld = [];
        $changedNew = [];
        foreach ($newValues as $key => $val) {
            if ((string) ($oldValues[$key] ?? '') !== (string) ($val ?? '')) {
                $changedOld[$key] = $oldValues[$key] ?? null;
                $changedNew[$key] = $val;
            }
        }

        if (! empty($changedNew)) {
            AuditLogger::log(
                action: 'updated',
                auditable: $employee,
                summary: "Updated employee {$employee->employee_code}",
                oldValues: $changedOld,
                newValues: $changedNew
            );
        }

        return redirect()
            ->route('admin.employees.show', $employee)
            ->with('status', "Employee {$employee->employee_code} updated.");
    }

    public function updateStatus(Request $request, Employee $employee): RedirectResponse
    {
        Gate::authorize('updateStatus', $employee);

        $validated = $request->validate([
            'employment_status' => ['required', Rule::in(array_keys(Employee::EMPLOYMENT_STATUSES))],
        ]);

        $oldStatus = $employee->employment_status;
        $newStatus = $validated['employment_status'];

        if ($oldStatus !== $newStatus) {
            $employee->update(['employment_status' => $newStatus]);

            AuditLogger::log(
                action: 'status_changed',
                auditable: $employee,
                summary: "Changed status of {$employee->employee_code} from {$oldStatus} to {$newStatus}",
                oldValues: ['employment_status' => $oldStatus],
                newValues: ['employment_status' => $newStatus]
            );
        }

        return back()->with('status', "Employee status updated to {$employee->employmentStatusLabel()}.");
    }

    public function linkUser(Request $request, Employee $employee): RedirectResponse
    {
        Gate::authorize('linkUser', $employee);
        $actor = $request->user();

        $validated = $request->validate([
            'user_id' => ['nullable', 'integer', 'exists:users,id', Rule::unique('employees', 'user_id')->ignore($employee->id)],
            'role_id' => ['nullable', 'integer', 'exists:roles,id'],
        ]);

        $oldUserId = $employee->user_id;
        $newUserId = ! empty($validated['user_id']) ? (int) $validated['user_id'] : null;

        if ($newUserId) {
            $targetUser = User::with('erpRole')->find($newUserId);
            if ($targetUser && $targetUser->isSuperAdmin() && ! $actor->isSuperAdmin()) {
                abort(403, 'Only Super Admin can associate or modify an administrator user.');
            }
        }

        $targetRole = ! empty($validated['role_id']) ? Role::with('permissions')->find($validated['role_id']) : null;
        if ($targetRole && ! $this->canActorAssignRole($actor, $targetRole)) {
            abort(403, 'You cannot assign a role with higher privileges than your own.');
        }

        DB::transaction(function () use ($employee, $validated, $newUserId, $targetRole, $actor): void {
            $employee->update(['user_id' => $newUserId]);

            if ($newUserId && $targetRole) {
                $user = User::find($newUserId);
                if ($user) {
                    $user->update([
                        'role_id' => $targetRole->id,
                        'role' => ($actor->isSuperAdmin() && $targetRole->slug === 'super-admin')
                            ? 'administrator'
                            : ($user->role === 'administrator' ? 'administrator' : 'staff'),
                    ]);
                }
            }
        });

        AuditLogger::log(
            action: 'user_linked',
            auditable: $employee,
            summary: $newUserId
                ? "Associated user ID {$newUserId} with employee {$employee->employee_code}"
                : "Unlinked user account from employee {$employee->employee_code}",
            oldValues: ['user_id' => $oldUserId],
            newValues: ['user_id' => $newUserId]
        );

        return redirect()
            ->route('admin.employees.show', ['employee' => $employee, 'tab' => 'employment'])
            ->with('status', 'User account association updated.');
    }

    public function photo(Employee $employee): Response
    {
        Gate::authorize('view', $employee);

        if (! $employee->profile_photo_path || ! Storage::disk('local')->exists($employee->profile_photo_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($employee->profile_photo_path);
    }

    public function uploadDocument(StoreEmployeeDocumentRequest $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validated();
        $file = $request->file('document');
        $path = $file->store('employee-documents/'.$employee->id, 'local');

        $document = $employee->documents()->create([
            'title' => $validated['title'],
            'document_type' => $validated['document_type'],
            'file_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize() ?: 0,
            'issue_date' => $validated['issue_date'] ?? null,
            'expiry_date' => $validated['expiry_date'] ?? null,
            'is_verified' => false,
            'notes' => $validated['notes'] ?? null,
            'uploaded_by' => Auth::id(),
        ]);

        AuditLogger::log(
            action: 'document_uploaded',
            auditable: $employee,
            summary: "Uploaded document '{$document->title}' ({$document->typeLabel()})",
            newValues: ['document_id' => $document->id, 'title' => $document->title, 'document_type' => $document->document_type]
        );

        return redirect()
            ->route('admin.employees.show', ['employee' => $employee, 'tab' => 'documents'])
            ->with('status', "Document '{$document->title}' uploaded.");
    }

    public function downloadDocument(Employee $employee, EmployeeDocument $document): StreamedResponse
    {
        abort_unless($document->employee_id === $employee->id, 404);
        Gate::authorize('viewDocument', [$employee, $document]);

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Document file not found.');
        }

        return Storage::disk('local')->download($document->file_path, $document->original_filename);
    }

    public function toggleVerifyDocument(Employee $employee, EmployeeDocument $document): RedirectResponse
    {
        abort_unless($document->employee_id === $employee->id, 404);
        Gate::authorize('manageDocuments', $employee);

        $document->update(['is_verified' => ! $document->is_verified]);

        AuditLogger::log(
            action: 'document_verified',
            auditable: $employee,
            summary: ($document->is_verified ? 'Verified' : 'Unverified')." document '{$document->title}'",
            newValues: ['document_id' => $document->id, 'is_verified' => $document->is_verified]
        );

        return redirect()
            ->route('admin.employees.show', ['employee' => $employee, 'tab' => 'documents'])
            ->with('status', "Document '{$document->title}' verification updated.");
    }

    public function destroyDocument(Employee $employee, EmployeeDocument $document): RedirectResponse
    {
        abort_unless($document->employee_id === $employee->id, 404);
        Gate::authorize('manageDocuments', $employee);

        $title = $document->title;
        if ($document->file_path && Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }
        $document->delete();

        AuditLogger::log(
            action: 'document_deleted',
            auditable: $employee,
            summary: "Deleted document '{$title}'",
            oldValues: ['title' => $title]
        );

        return redirect()
            ->route('admin.employees.show', ['employee' => $employee, 'tab' => 'documents'])
            ->with('status', "Document '{$title}' deleted.");
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        Gate::authorize('delete', $employee);

        $code = $employee->employee_code;
        $name = $employee->fullName();

        if ($employee->profile_photo_path && Storage::disk('local')->exists($employee->profile_photo_path)) {
            Storage::disk('local')->delete($employee->profile_photo_path);
        }

        foreach ($employee->documents as $doc) {
            if ($doc->file_path && Storage::disk('local')->exists($doc->file_path)) {
                Storage::disk('local')->delete($doc->file_path);
            }
        }

        AuditLogger::log(
            action: 'deleted',
            auditable: $employee,
            summary: "Deleted employee {$code} ({$name})",
            oldValues: $employee->only(['employee_code', 'first_name', 'last_name', 'email'])
        );

        $employee->delete();

        return redirect()
            ->route('admin.employees')
            ->with('status', "Employee {$code} deleted.");
    }

    private function canActorAssignRole(User $actor, Role $role): bool
    {
        if ($actor->isSuperAdmin()) {
            return true;
        }

        if ($role->slug === 'super-admin') {
            return false;
        }

        foreach ($role->permissions as $permission) {
            if (! $actor->hasPermission($permission->slug)) {
                return false;
            }
        }

        return true;
    }
}
