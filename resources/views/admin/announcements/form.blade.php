@extends('admin.layout', [
    'heading' => $announcement->exists ? 'Edit Announcement' : 'New Announcement',
    'title' => $announcement->exists ? 'Edit Announcement' : 'New Announcement',
])

@section('content')
<section class="panel invoice-panel">
    <div class="invoice-panel-head">
        <h2>{{ $announcement->exists ? 'Edit Announcement' : 'Create Announcement' }}</h2>
        <a class="admin-button secondary" href="{{ route('admin.announcements') }}">Back</a>
    </div>

    <form class="invoice-form-sections" method="POST" action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}">
        @csrf
        @if ($announcement->exists)
            @method('PUT')
        @endif

        <div class="invoice-section-card">
            <div class="invoice-form-grid">
                <label class="full">
                    Title
                    <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required>
                    @error('title') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>
                    Priority
                    <select name="priority" required>
                        @foreach (\App\Models\Hr\Announcement::PRIORITIES as $key => $label)
                            <option value="{{ $key }}" @selected(old('priority', $announcement->priority) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Target Department
                    <select name="target_department_id">
                        <option value="">All Company</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}" @selected((string) old('target_department_id', $announcement->target_department_id) === (string) $dept->id)>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Publish Date
                    <input type="date" name="publish_at" value="{{ old('publish_at', $announcement->publish_at?->format('Y-m-d')) }}">
                </label>

                <label>
                    Expires Date
                    <input type="date" name="expires_at" value="{{ old('expires_at', $announcement->expires_at?->format('Y-m-d')) }}">
                </label>

                <label class="full">
                    Content
                    <textarea name="content" rows="5" required>{{ old('content', $announcement->content) }}</textarea>
                    @error('content') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label class="full" style="display:flex; align-items:center; gap:10px; flex-direction:row;">
                    <input type="checkbox" name="is_published" value="1" style="width:18px; min-height:18px;" @checked(old('is_published', $announcement->is_published ?? true))>
                    <span>Published</span>
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="admin-button">{{ $announcement->exists ? 'Update' : 'Publish Announcement' }}</button>
            <a class="admin-button secondary" href="{{ route('admin.announcements') }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
