@extends('admin.layout', [
    'heading' => $role->exists ? 'Edit Role '.$role->name : 'Add Role',
    'title' => $role->exists ? 'Edit Role' : 'Add Role',
])

@section('content')
<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>{{ $role->exists ? 'Edit Role '.$role->name : 'Create ERP Role' }}</h2>
        <a class="admin-button secondary" href="{{ route('admin.roles') }}">Back</a>
    </div>

    @if ($errors->any())
        <div class="admin-alert">Please fix the validation errors below.</div>
    @endif

    <form class="invoice-form-sections" method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}">
        @csrf
        @if ($role->exists)
            @method('PUT')
        @endif

        <div class="invoice-section-card">
            <div class="invoice-form-grid">
                <label>
                    Role Name
                    <input type="text" name="name" value="{{ old('name', $role->name) }}" placeholder="e.g. HR Executive" required>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Role Slug
                    <input type="text" name="slug" value="{{ old('slug', $role->slug) }}" placeholder="e.g. hr-executive" {{ $role->is_system ? 'readonly' : 'required' }}>
                    @error('slug') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="full">
                    Description
                    <input type="text" name="description" value="{{ old('description', $role->description) }}" placeholder="Brief description of responsibilities">
                </label>

                <label class="full" style="display:flex; align-items:center; gap:10px; flex-direction:row;">
                    <input
                        type="checkbox"
                        name="can_access_admin"
                        value="1"
                        style="width:18px; min-height:18px;"
                        @checked(old('can_access_admin', $role->can_access_admin ?? true))
                        @disabled($role->slug === 'super-admin')
                    >
                    <span>Allow users with this role to access the <strong>/admin</strong> backend console (uncheck for <strong>/portal</strong>-only access)</span>
                </label>
            </div>
        </div>

        <div class="invoice-section-card">
            <h3 class="invoice-section-title">Module Permissions</h3>
            @php
                $selected = old('permissions', $assignedPermissionIds);
            @endphp
            <div class="perm-matrix-grid">
                @foreach ($permissionGroups as $module => $perms)
                    <div class="perm-group-card">
                        <h4>{{ str_replace('_', ' ', $module) }}</h4>
                        <div class="perm-check-list">
                            @foreach ($perms as $perm)
                                <label class="perm-check-item">
                                    <input
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $perm->id }}"
                                        @checked(in_array($perm->id, $selected))
                                    >
                                    <span>
                                        <strong>{{ $perm->name }}</strong>
                                        <small style="color:#64748b; display:block;">{{ $perm->slug }}</small>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="admin-button">{{ $role->exists ? 'Update Role' : 'Create Role' }}</button>
            <a class="admin-button secondary" href="{{ route('admin.roles') }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
