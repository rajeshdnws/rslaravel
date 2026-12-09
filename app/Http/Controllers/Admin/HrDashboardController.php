<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hr\Announcement;
use App\Models\Hr\Employee;
use App\Models\Hr\EmployeeOnboardingTask;
use App\Models\Hr\EmployeeResignation;
use App\Models\Hr\LeaveApplication;
use App\Models\Hr\ProbationReview;
use App\Models\HrDocuments\HrDocumentTemplate;
use App\Models\HrDocuments\HrDocumentType;
use App\Models\HrDocuments\HrGeneratedDocument;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HrDashboardController extends Controller
{
    public function dashboard(): View
    {
        $totalEmployees = Employee::whereNotIn('employment_type', ['intern', 'trainee'])->count();
        $totalInternsTrainees = Employee::whereIn('employment_type', ['intern', 'trainee'])->count();
        $pendingOnboarding = EmployeeOnboardingTask::where('status', 'pending')->count();
        $pendingLeaves = LeaveApplication::whereIn('status', ['pending_manager', 'pending_hr'])->count();
        $pendingExits = EmployeeResignation::where('status', 'submitted')->count();

        $docStats = Schema::hasTable('hr_generated_documents')
            ? [
                'total' => HrGeneratedDocument::count(),
                'pending_approval' => HrGeneratedDocument::whereIn('status', ['submitted', 'under_review'])->count(),
                'issued_this_month' => HrGeneratedDocument::where('status', 'issued')
                    ->whereMonth('issue_date', now()->month)
                    ->whereYear('issue_date', now()->year)
                    ->count(),
                'templates' => HrDocumentTemplate::where('is_active', true)->count(),
            ]
            : ['total' => 0, 'pending_approval' => 0, 'issued_this_month' => 0, 'templates' => 0];

        return view('admin.hr.dashboard', [
            'totalEmployees' => $totalEmployees,
            'totalInternsTrainees' => $totalInternsTrainees,
            'pendingOnboarding' => $pendingOnboarding,
            'pendingLeaves' => $pendingLeaves,
            'pendingExits' => $pendingExits,
            'docStats' => $docStats,
            'recentEmployees' => Employee::with(['department', 'designation'])->latest('id')->limit(6)->get(),
        ]);
    }

    public function recruitment(): View
    {
        $newJoiners = Employee::with(['department', 'designation', 'onboardingTasks'])
            ->latest('joining_date')
            ->latest('id')
            ->limit(20)
            ->get();

        $probationsDue = ProbationReview::with(['employee.department', 'employee.designation'])
            ->where('outcome', 'pending')
            ->orderBy('probation_end_date')
            ->limit(10)
            ->get();

        return view('admin.hr.recruitment', [
            'newJoiners' => $newJoiners,
            'probationsDue' => $probationsDue,
        ]);
    }

    public function internships(): View
    {
        $interns = Employee::with(['department', 'designation', 'reportingManager'])
            ->whereIn('employment_type', ['intern', 'trainee'])
            ->latest('id')
            ->paginate(20);

        $internDocTypes = Schema::hasTable('hr_document_types')
            ? HrDocumentType::whereIn('recipient_scope', ['intern', 'trainee', 'intern_trainee'])
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
            : collect();

        return view('admin.hr.internships', [
            'interns' => $interns,
            'internDocTypes' => $internDocTypes,
        ]);
    }

    public function policies(): View
    {
        $policyTemplates = Schema::hasTable('hr_document_templates')
            ? HrDocumentTemplate::with(['documentType', 'category'])
                ->whereHas('documentType', fn ($q) => $q->whereIn('code', ['EMP_NDA', 'EMP_COC', 'GEN_CONFIDENTIALITY', 'GEN_POLICY_ACCEPTANCE', 'GEN_UNDERTAKING']))
                ->where('is_active', true)
                ->get()
            : collect();

        $policyNotices = Announcement::where('is_active', true)
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.hr.policies', [
            'policyTemplates' => $policyTemplates,
            'policyNotices' => $policyNotices,
        ]);
    }
}
