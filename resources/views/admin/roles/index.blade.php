@extends('admin.layout', ['heading' => 'Roles & Permissions', 'title' => 'Roles & Permissions'])

@section('content')
<p class="invoice-subtitle">Define ERP roles and granular permissions for HR, private employee records, financial data, and billing</p>

@if (session('status'))
    <div class="admin-notice">{{ session('status') }}</div>
@endif

@if (session('alert'))
    <div class="admin-alert">{{ session('alert') }}</div>
@endif

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Roles ({{ $roles->total() }})</h2>
        @can('create', \App\Models\Security\Role::class)
            <a class="btn-new-invoice" href="{{ route('admin.roles.create') }}">+ Add Role</a>
        @endcan
    </div>

    <form method="GET" action="{{ route('admin.roles') }}" class="invoice-toolbar" style="gap:10px;">
        <input type="search" name="q" value="{{ $search }}" placeholder="Search role name or slug..." style="max-width:260px; min-height:38px;">
        <button type="submit" class="admin-button secondary" style="min-height:38px;">Search</button>
        @if ($search !== '')
            <a href="{{ route('admin.roles') }}" class="admin-button secondary" style="min-height:38px; display:inline-flex; align-items:center;">Clear</a>
        @endif
    </form>

    <div class="table-wrap">
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>ROLE</th>
                    <th>SLUG</th>
                    <th>ADMIN ACCESS</th>
                    <th>PERMISSIONS</th>
                    <th>USERS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($roles as $role)
                    <tr>
                        <td>
                            <strong>{{ $role->name }}</strong>
                            @if ($role->description)
                                <div style="font-size:12px; color:#64748b;">{{ $role->description }}</div>
                            @endif
                        </td>
                        <td><code>{{ $role->slug }}</code></td>
                        <td>
                            <x-admin.badge :variant="$role->can_access_admin ? 'active' : 'inactive'">
                                {{ $role->can_access_admin ? 'Backend Allowed' : 'Portal Only' }}
                            </x-admin.badge>
                        </td>
                        <td>{{ $role->slug === 'super-admin' ? 'All (Unrestricted)' : $role->permissions_count }}</td>
                        <td>{{ $role->users_count }}</td>
                        <td class="actions-td">
                            <div class="invoice-actions">
                                @can('update', $role)
                                    <a class="quick-status-btn" href="{{ route('admin.roles.edit', $role) }}">Edit</a>
                                @endcan
                                @can('delete', $role)
                                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" data-confirm="Delete role {{ $role->name }}?" data-confirm-title="Delete Role">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="quick-status-btn quick-status-btn--due">Delete</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:28px; color:#64748b;">No roles found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($roles->hasPages())
        <nav class="pagination" aria-label="Roles pagination">
            @if ($roles->onFirstPage())
                <span class="page-link disabled">Previous</span>
            @else
                <a class="page-link" href="{{ $roles->previousPageUrl() }}">Previous</a>
            @endif
            <span class="page-status">Page {{ $roles->currentPage() }} of {{ $roles->lastPage() }}</span>
            @if ($roles->hasMorePages())
                <a class="page-link" href="{{ $roles->nextPageUrl() }}">Next</a>
            @else
                <span class="page-link disabled">Next</span>
            @endif
        </nav>
    @endif
</section>
@endsection
