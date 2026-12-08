@extends('employee.layout', ['heading' => 'Change Password', 'title' => 'Change Password'])

@section('content')
<x-admin.page-header
    eyebrow="Account Security"
    title="Change Password"
    subtitle="Update your Employee Portal login password. Use a strong password with at least 8 characters."
>
    <x-slot:actions>
        <a class="admin-button secondary btn-sm" href="{{ route('employee.profile') }}">Back to Profile</a>
    </x-slot:actions>
</x-admin.page-header>

@if (session('status'))
    <x-admin.alert type="success">{{ session('status') }}</x-admin.alert>
@endif

@if ($errors->any())
    <x-admin.alert type="error">{{ $errors->first() }}</x-admin.alert>
@endif

<section class="panel invoice-panel" style="max-width:640px;">
    <div class="invoice-panel-head">
        <h2>Update Login Password</h2>
    </div>

    <form method="POST" action="{{ route('employee.password.update') }}" class="invoice-form-sections">
        @csrf
        @method('PUT')

        <div class="invoice-section-card">
            <div class="invoice-form-grid">
                <label class="full">
                    Current Password <span class="req-star">*</span>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <input type="password" name="current_password" id="portal-current-password" required autocomplete="current-password" style="flex:1;">
                        <button type="button" class="admin-button secondary btn-sm" data-toggle-pwd="portal-current-password">Show</button>
                    </div>
                    @error('current_password') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="full">
                    New Password <span class="req-star">*</span>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <input type="password" name="password" id="portal-new-password" required minlength="8" autocomplete="new-password" placeholder="Minimum 8 characters" style="flex:1;">
                        <button type="button" class="admin-button secondary btn-sm" data-toggle-pwd="portal-new-password">Show</button>
                    </div>
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="full">
                    Confirm New Password <span class="req-star">*</span>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <input type="password" name="password_confirmation" id="portal-confirm-password" required minlength="8" autocomplete="new-password" placeholder="Re-enter new password" style="flex:1;">
                        <button type="button" class="admin-button secondary btn-sm" data-toggle-pwd="portal-confirm-password">Show</button>
                    </div>
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="admin-button">Update Password</button>
            <a class="admin-button secondary" href="{{ route('employee.profile') }}">Cancel</a>
        </div>
    </form>
</section>

<script>
(() => {
    document.querySelectorAll('[data-toggle-pwd]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.getAttribute('data-toggle-pwd'));
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Hide' : 'Show';
        });
    });
})();
</script>
@endsection
