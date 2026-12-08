@extends('admin.layout', [
    'heading' => $department->exists ? 'Edit Department '.$department->name : 'Add Department',
    'title' => $department->exists ? 'Edit Department' : 'Add Department',
])

@section('content')
<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>{{ $department->exists ? 'Edit Department' : 'New Department' }}</h2>
        <a class="admin-button secondary" href="{{ route('admin.departments') }}">Back</a>
    </div>

    <form class="invoice-form-sections" method="POST" action="{{ $department->exists ? route('admin.departments.update', $department) : route('admin.departments.store') }}">
        @csrf
        @if ($department->exists)
            @method('PUT')
        @endif

        <div class="invoice-section-card">
            <div class="invoice-form-grid">
                <label>
                    Department Name
                    <input type="text" name="name" value="{{ old('name', $department->name) }}" placeholder="e.g. Engineering" required>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Department Code
                    <input type="text" name="code" value="{{ old('code', $department->code) }}" placeholder="e.g. ENG" required>
                    @error('code') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Department Head
                    <select name="head_user_id">
                        <option value="">No head assigned</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" @selected((string) old('head_user_id', $department->head_user_id) === (string) $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                        @endforeach
                    </select>
                </label>

                <label style="display:flex; align-items:center; gap:10px; flex-direction:row; align-self:end; min-height:42px;">
                    <input type="checkbox" name="is_active" value="1" style="width:18px; min-height:18px;" @checked(old('is_active', $department->is_active ?? true))>
                    <span>Department is active</span>
                </label>

                <label class="full">
                    Description
                    <textarea name="description" rows="3">{{ old('description', $department->description) }}</textarea>
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="admin-button">{{ $department->exists ? 'Update Department' : 'Save Department' }}</button>
            <a class="admin-button secondary" href="{{ route('admin.departments') }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
