<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hr\Announcement;
use App\Models\Hr\Department;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $canManage = $user->hasPermission('announcements.manage');

        $query = Announcement::query()->with(['department', 'creator'])->latest('id');

        if (! $canManage) {
            $query->visibleForEmployee($user->employee);
        }

        return view('admin.announcements.index', [
            'announcements' => $query->paginate(15)->withQueryString(),
            'canManage' => $canManage,
        ]);
    }

    public function create(): View
    {
        return view('admin.announcements.form', [
            'announcement' => new Announcement(['priority' => 'normal', 'is_published' => true, 'publish_at' => now()->toDateString()]),
            'departments' => Department::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string', 'max:5000'],
            'priority' => ['required', Rule::in(array_keys(Announcement::PRIORITIES))],
            'target_department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'publish_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:publish_at'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $announcement = Announcement::create([
            ...$validated,
            'is_published' => $request->boolean('is_published', true),
            'created_by' => Auth::id(),
        ]);

        AuditLogger::log('announcement_created', $announcement, "Published announcement '{$announcement->title}'");

        return redirect()
            ->route('admin.announcements')
            ->with('status', 'Announcement saved.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.form', [
            'announcement' => $announcement,
            'departments' => Department::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string', 'max:5000'],
            'priority' => ['required', Rule::in(array_keys(Announcement::PRIORITIES))],
            'target_department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'publish_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:publish_at'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $announcement->update([
            ...$validated,
            'is_published' => $request->boolean('is_published'),
        ]);

        AuditLogger::log('announcement_updated', $announcement, "Updated announcement '{$announcement->title}'");

        return redirect()
            ->route('admin.announcements')
            ->with('status', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $title = $announcement->title;
        AuditLogger::log('announcement_deleted', $announcement, "Deleted announcement '{$title}'");
        $announcement->delete();

        return redirect()
            ->route('admin.announcements')
            ->with('status', 'Announcement deleted.');
    }
}
