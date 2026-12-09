@extends('admin.layout', ['heading' => 'Authorized Signatories', 'title' => 'Authorized Signatories'])

@section('content')
<x-admin.page-header
    eyebrow="HR DOCUMENT CONFIGURATION"
    title="Authorized Signatories &amp; Company Stamps"
    subtitle="Manage signatory profiles, private signature scans, and official stamp assets."
>
    <x-slot:actions>
        <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.templates.index') }}">Document Templates</a>
        <a class="admin-button secondary btn-sm" href="{{ route('admin.hr.documents.types.index') }}">Document Types</a>
    </x-slot:actions>
</x-admin.page-header>

@if (session('status'))
    <x-admin.alert type="success">{{ session('status') }}</x-admin.alert>
@endif
@if ($errors->any())
    <x-admin.alert type="error">{{ $errors->first() }}</x-admin.alert>
@endif

<section class="panel invoice-panel" style="margin-bottom:20px;">
    <div class="invoice-panel-head">
        <h2>Add Authorized Signatory</h2>
    </div>
    <form method="POST" action="{{ route('admin.hr.documents.signatories.store') }}" enctype="multipart/form-data" class="invoice-form-grid">
        @csrf
        <label>
            Link Employee (Optional)
            <select name="employee_id">
                <option value="">External / Director Profile</option>
                @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->employee_code }} — {{ $emp->fullName() }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Signatory Full Name *
            <input type="text" name="name" required placeholder="e.g. Rajesh Kumar">
        </label>
        <label>
            Designation *
            <input type="text" name="designation" required placeholder="e.g. Director & CEO">
        </label>
        <label>
            Email
            <input type="email" name="email" placeholder="hr@rsorangetech.com">
        </label>
        <label>
            Signature Image (PNG/JPG/WEBP max 2MB)
            <input type="file" name="signature" accept="image/png,image/jpeg,image/webp">
        </label>
        <label>
            Company Stamp Image (PNG/JPG/WEBP max 2MB)
            <input type="file" name="stamp" accept="image/png,image/jpeg,image/webp">
        </label>
        <label style="display:flex; align-items:center; gap:6px;">
            <input type="checkbox" name="is_default" value="1"> Set as Default Signatory
        </label>
        <div style="display:flex; align-items:end;">
            <button type="submit" class="admin-button">Add Signatory</button>
        </div>
    </form>
</section>

<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>Signatories ({{ $signatories->count() }})</h2>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name &amp; Designation</th>
                    <th>Email</th>
                    <th>Signature</th>
                    <th>Stamp</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($signatories as $sig)
                    <tr>
                        <td>
                            <strong>{{ $sig->name }}</strong>
                            @if ($sig->is_default)
                                <span class="status-pill" style="background:#EFF6FF; color:#1D4ED8; margin-left:6px;">Default</span>
                            @endif
                            <br><small style="color:var(--muted);">{{ $sig->designation }}</small>
                        </td>
                        <td>{{ $sig->email ?: '-' }}</td>
                        <td>
                            @if ($sig->signature_path)
                                <img src="{{ route('admin.hr.documents.signatories.asset', [$sig, 'signature']) }}" alt="Signature" style="max-height:38px; width:auto;">
                            @else
                                <span style="color:var(--muted);">Text only</span>
                            @endif
                        </td>
                        <td>
                            @if ($sig->stamp_path)
                                <img src="{{ route('admin.hr.documents.signatories.asset', [$sig, 'stamp']) }}" alt="Stamp" style="max-height:42px; width:auto;">
                            @else
                                <span style="color:var(--muted);">-</span>
                            @endif
                        </td>
                        <td>
                            <x-admin.badge :variant="$sig->is_active ? 'PAID' : 'CANCELLED'">{{ $sig->is_active ? 'Active' : 'Inactive' }}</x-admin.badge>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.hr.documents.signatories.toggle', $sig) }}" style="margin:0;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="admin-button secondary btn-sm">{{ $sig->is_active ? 'Deactivate' : 'Activate' }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:var(--muted);">No signatories configured yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
