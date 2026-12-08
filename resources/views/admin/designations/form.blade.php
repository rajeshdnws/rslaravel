@extends('admin.layout', [
    'heading' => $designation->exists ? 'Edit Designation '.$designation->name : 'Add Designation',
    'title' => $designation->exists ? 'Edit Designation' : 'Add Designation',
])

@section('content')
<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>{{ $designation->exists ? 'Edit Designation' : 'New Designation' }}</h2>
        <a class="admin-button secondary" href="{{ route('admin.designations') }}">Back</a>
    </div>

    <form class="invoice-form-sections" method="POST" action="{{ $designation->exists ? route('admin.designations.update', $designation) : route('admin.designations.store') }}">
        @csrf
        @if ($designation->exists)
            @method('PUT')
        @endif

        <div class="invoice-section-card">
            <div class="invoice-form-grid">
                <label>
                    Designation Title
                    <input type="text" name="name" value="{{ old('name', $designation->name) }}" placeholder="e.g. Senior Laravel Developer" required>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Code
                    <input type="text" name="code" value="{{ old('code', $designation->code) }}" placeholder="e.g. SR-DEV" required>
                    @error('code') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Department
                    <select name="department_id">
                        <option value="">All / General</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}" @selected((string) old('department_id', $designation->department_id) === (string) $dept->id)>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Level
                    <select name="level">
                        <option value="">Select level</option>
                        @foreach (\App\Models\Hr\Designation::LEVELS as $lvl)
                            <option value="{{ $lvl }}" @selected(old('level', $designation->level) === $lvl)>{{ $lvl }}</option>
                        @endforeach
                    </select>
                </label>

                <label style="display:flex; align-items:center; gap:10px; flex-direction:row;">
                    <input type="checkbox" name="is_active" value="1" style="width:18px; min-height:18px;" @checked(old('is_active', $designation->is_active ?? true))>
                    <span>Designation is active</span>
                </label>

                <label class="full">
                    Description
                    <textarea name="description" rows="3">{{ old('description', $designation->description) }}</textarea>
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="admin-button">{{ $designation->exists ? 'Update Designation' : 'Save Designation' }}</button>
            <a class="admin-button secondary" href="{{ route('admin.designations') }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
