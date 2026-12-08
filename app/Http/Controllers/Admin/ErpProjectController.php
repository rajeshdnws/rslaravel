<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hr\Department;
use App\Models\Hr\Employee;
use App\Models\Projects\ErpProject;
use App\Models\Projects\ErpTask;
use App\Models\Projects\ErpTaskComment;
use App\Notifications\ErpWorkflowNotification;
use App\Services\Security\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ErpProjectController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->toString();
        $priority = $request->string('priority')->trim()->toString();

        $query = ErpProject::query()
            ->with(['manager', 'department'])
            ->withCount(['tasks', 'members'])
            ->latest('id');

        if ($status !== '' && array_key_exists($status, ErpProject::STATUSES)) {
            $query->where('status', $status);
        }
        if ($priority !== '' && array_key_exists($priority, ErpProject::PRIORITIES)) {
            $query->where('priority', $priority);
        }

        return view('admin.projects.index', [
            'projects' => $query->paginate(15)->withQueryString(),
            'employees' => Employee::whereNotIn('employment_status', ['terminated'])->orderBy('first_name')->get(),
            'departments' => Department::where('is_active', true)->orderBy('name')->get(),
            'activeStatus' => $status,
            'activePriority' => $priority,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'client_name' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:3000'],
            'project_manager_id' => ['nullable', 'integer', 'exists:employees,id'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'status' => ['required', Rule::in(array_keys(ErpProject::STATUSES))],
            'priority' => ['required', Rule::in(array_keys(ErpProject::PRIORITIES))],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'budget_amount' => ['nullable', 'numeric', 'min:0'],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer', 'exists:employees,id'],
        ]);

        $project = DB::transaction(function () use ($validated, $request): ErpProject {
            $project = ErpProject::create([
                'project_code' => ErpProject::generateNextCode(),
                'name' => $validated['name'],
                'client_name' => $validated['client_name'] ?? null,
                'description' => $validated['description'] ?? null,
                'project_manager_id' => $validated['project_manager_id'] ?? null,
                'department_id' => $validated['department_id'] ?? null,
                'status' => $validated['status'],
                'priority' => $validated['priority'],
                'start_date' => $validated['start_date'] ?? null,
                'due_date' => $validated['due_date'] ?? null,
                'budget_amount' => $validated['budget_amount'] ?? null,
                'created_by' => $request->user()->id,
            ]);

            $memberIds = collect($validated['member_ids'] ?? [])
                ->when($project->project_manager_id, fn ($c) => $c->push($project->project_manager_id))
                ->unique()
                ->values();

            foreach ($memberIds as $empId) {
                $project->members()->attach($empId, [
                    'project_role' => ((int) $empId === $project->project_manager_id) ? 'Project Manager' : 'Contributor',
                    'assigned_at' => now(),
                ]);
            }

            AuditLogger::log('erp_project_created', $project, "Created project {$project->project_code}: {$project->name}");

            return $project;
        });

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('status', "Project {$project->project_code} created.");
    }

    public function show(ErpProject $project): View
    {
        Gate::authorize('view', $project);

        $project->load([
            'manager',
            'department',
            'members',
            'tasks.assignee',
            'tasks.comments.user',
        ]);

        return view('admin.projects.show', [
            'project' => $project,
            'employees' => Employee::whereNotIn('employment_status', ['terminated'])->orderBy('first_name')->get(),
        ]);
    }

    public function updateStatus(Request $request, ErpProject $project): RedirectResponse
    {
        Gate::authorize('manage', $project);

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(ErpProject::STATUSES))],
        ]);

        $project->update([
            'status' => $validated['status'],
            'completed_at' => $validated['status'] === 'completed' ? now() : $project->completed_at,
        ]);
        $project->recalculateProgress();

        AuditLogger::log('erp_project_status_updated', $project, "Project {$project->project_code} marked {$validated['status']}");

        return back()->with('status', 'Project status updated.');
    }

    public function assignMember(Request $request, ErpProject $project): RedirectResponse
    {
        Gate::authorize('manage', $project);

        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'project_role' => ['required', 'string', 'max:60'],
        ]);

        $project->members()->syncWithoutDetaching([
            $validated['employee_id'] => [
                'project_role' => $validated['project_role'],
                'assigned_at' => now(),
            ],
        ]);

        $emp = Employee::with('user')->find($validated['employee_id']);
        if ($emp?->user) {
            $emp->user->notify(new ErpWorkflowNotification(
                category: 'projects',
                title: "Assigned to Project {$project->project_code}",
                message: "You were assigned to project '{$project->name}' as {$validated['project_role']}.",
                actionUrl: route('employee.projects')
            ));
        }

        AuditLogger::log('erp_project_member_assigned', $project, "Assigned employee #{$validated['employee_id']} to {$project->project_code}");

        return back()->with('status', 'Team member assigned to project.');
    }

    public function removeMember(ErpProject $project, Employee $employee): RedirectResponse
    {
        Gate::authorize('manage', $project);
        $project->members()->detach($employee->id);

        return back()->with('status', 'Member removed from project.');
    }

    public function storeTask(Request $request, ErpProject $project): RedirectResponse
    {
        Gate::authorize('manage', $project);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:3000'],
            'assigned_to' => ['nullable', 'integer', 'exists:employees,id'],
            'status' => ['required', Rule::in(array_keys(ErpTask::STATUSES))],
            'priority' => ['required', Rule::in(array_keys(ErpTask::PRIORITIES))],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
        ]);

        $task = DB::transaction(function () use ($project, $validated, $request): ErpTask {
            $task = new ErpTask([
                ...$validated,
                'task_code' => ErpTask::generateNextCode(),
                'project_id' => $project->id,
                'created_by' => $request->user()->id,
                'completed_at' => $validated['status'] === 'completed' ? now() : null,
            ]);
            $task->progress_percent = $task->defaultProgressForStatus($validated['status']);
            $task->save();

            if (! empty($validated['assigned_to'])) {
                $project->members()->syncWithoutDetaching([
                    $validated['assigned_to'] => ['project_role' => 'Contributor', 'assigned_at' => now()],
                ]);

                $assignee = Employee::with('user')->find($validated['assigned_to']);
                if ($assignee?->user) {
                    $assignee->user->notify(new ErpWorkflowNotification(
                        category: 'projects',
                        title: "New Task Assigned: {$task->task_code}",
                        message: "{$task->title} in {$project->name} (Priority: ".strtoupper($task->priority).').',
                        actionUrl: route('employee.tasks.show', $task)
                    ));
                }
            }

            $project->recalculateProgress();
            AuditLogger::log('erp_task_created', $task, "Created task {$task->task_code} in {$project->project_code}");

            return $task;
        });

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('status', "Task {$task->task_code} created.");
    }

    public function showTask(ErpTask $task): View
    {
        Gate::authorize('view', $task);

        $task->load(['project.manager', 'assignee', 'comments.user', 'comments.employee']);

        return view('admin.projects.task-show', [
            'task' => $task,
        ]);
    }

    public function updateTask(Request $request, ErpTask $task): RedirectResponse
    {
        Gate::authorize('updateStatus', $task);

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(ErpTask::STATUSES))],
            'priority' => ['nullable', Rule::in(array_keys(ErpTask::PRIORITIES))],
            'actual_hours' => ['nullable', 'numeric', 'min:0'],
            'progress_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        $status = $validated['status'];
        $progress = $validated['progress_percent'] ?? $task->defaultProgressForStatus($status);
        if ($status === 'completed') {
            $progress = 100;
        }

        $task->update([
            'status' => $status,
            'priority' => $validated['priority'] ?? $task->priority,
            'actual_hours' => $validated['actual_hours'] ?? $task->actual_hours,
            'progress_percent' => $progress,
            'completed_at' => $status === 'completed' ? now() : null,
        ]);

        $task->project->recalculateProgress();
        AuditLogger::log('erp_task_updated', $task, "Updated task {$task->task_code} to {$status} ({$progress}%)");

        return back()->with('status', "Task {$task->task_code} updated.");
    }

    public function addComment(Request $request, ErpTask $task): RedirectResponse
    {
        Gate::authorize('comment', $task);

        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        $comment = ErpTaskComment::create([
            'task_id' => $task->id,
            'user_id' => $request->user()->id,
            'employee_id' => $request->user()->employee?->id,
            'comment' => $validated['comment'],
        ]);

        AuditLogger::log('erp_task_comment_added', $task, "Commented on task {$task->task_code}");

        return back()->with('status', 'Comment posted.');
    }

    public function reports(): View
    {
        $projects = ErpProject::with(['manager', 'tasks'])->orderByDesc('id')->get();

        $totalTasks = ErpTask::count();
        $completedTasks = ErpTask::where('status', 'completed')->count();
        $overdueTasks = ErpTask::where('status', '!=', 'completed')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', today()->toDateString())
            ->count();

        $taskBreakdown = [];
        foreach (ErpTask::STATUSES as $key => $label) {
            $taskBreakdown[$key] = [
                'label' => $label,
                'count' => ErpTask::where('status', $key)->count(),
            ];
        }

        return view('admin.projects.reports', [
            'projects' => $projects,
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasks,
            'overdueTasks' => $overdueTasks,
            'taskBreakdown' => $taskBreakdown,
        ]);
    }
}
