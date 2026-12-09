<?php

namespace App\Models\Hr;

use App\Models\Payroll\PayrollAdjustment;
use App\Models\Payroll\PayrollItem;
use App\Models\Payroll\SalaryAdvance;
use App\Models\Payroll\SalaryStructure;
use App\Models\Projects\ErpProject;
use App\Models\Projects\ErpTask;
use App\Models\Security\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Employee extends Model
{
    use HasFactory;

    public const EMPLOYMENT_TYPES = [
        'full_time' => 'Full Time',
        'part_time' => 'Part Time',
        'contract' => 'Contract',
        'intern' => 'Intern',
        'trainee' => 'Trainee',
        'freelance' => 'Freelance',
    ];

    public const EMPLOYMENT_STATUSES = [
        'active' => 'Active',
        'probation' => 'Probation',
        'on_leave' => 'On Leave',
        'notice_period' => 'Notice Period',
        'resigned' => 'Resigned',
        'terminated' => 'Terminated',
        'inactive' => 'Inactive',
    ];

    public const FINANCIAL_FIELDS = [
        'salary_monthly',
        'bank_name',
        'bank_account_holder',
        'bank_account_number',
        'bank_ifsc',
        'pan_number',
        'aadhaar_number',
        'uan_number',
    ];

    protected $fillable = [
        'employee_code',
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'date_of_birth',
        'joining_date',
        'internship_start_date',
        'internship_end_date',
        'department_id',
        'designation_id',
        'reporting_manager_id',
        'employment_type',
        'employment_status',
        'profile_photo_path',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relation',
        'salary_monthly',
        'stipend_monthly',
        'training_domain',
        'college_institution',
        'bank_name',
        'bank_account_holder',
        'bank_account_number',
        'bank_ifsc',
        'pan_number',
        'aadhaar_number',
        'uan_number',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'joining_date' => 'date',
            'internship_start_date' => 'date',
            'internship_end_date' => 'date',
            'salary_monthly' => 'decimal:2',
            'stipend_monthly' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class);
    }

    public function reportingManager(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reporting_manager_id');
    }

    public function subordinates(): HasMany
    {
        return $this->hasMany(self::class, 'reporting_manager_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(EmployeeDocument::class)->latest();
    }

    public function generatedDocuments(): HasMany
    {
        return $this->hasMany(\App\Models\HrDocuments\HrGeneratedDocument::class, 'employee_id')->latest('id');
    }

    public function isInternOrTrainee(): bool
    {
        return in_array($this->employment_type, ['intern', 'trainee'], true);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function auditLogs(): MorphMany
    {
        return $this->morphMany(AuditLog::class, 'auditable')->latest('created_at')->latest('id');
    }

    public function onboardingTasks(): HasMany
    {
        return $this->hasMany(EmployeeOnboardingTask::class)->orderBy('id');
    }

    public function probationReviews(): HasMany
    {
        return $this->hasMany(ProbationReview::class)->latest('probation_end_date');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(EmployeeMovement::class)->latest('effective_date')->latest('id');
    }

    public function resignations(): HasMany
    {
        return $this->hasMany(EmployeeResignation::class)->latest('resignation_date');
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class)->latest('attendance_date');
    }

    public function attendanceCorrections(): HasMany
    {
        return $this->hasMany(AttendanceCorrection::class)->latest('attendance_date');
    }

    public function leaveBalances(): HasMany
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function leaveApplications(): HasMany
    {
        return $this->hasMany(LeaveApplication::class)->latest('start_date');
    }

    public function salaryStructures(): HasMany
    {
        return $this->hasMany(SalaryStructure::class)->orderByDesc('revision_number')->orderByDesc('id');
    }

    public function currentSalaryStructure(): HasOne
    {
        return $this->hasOne(SalaryStructure::class)->where('is_current', true)->latest('revision_number');
    }

    public function payrollAdjustments(): HasMany
    {
        return $this->hasMany(PayrollAdjustment::class)->latest('id');
    }

    public function salaryAdvances(): HasMany
    {
        return $this->hasMany(SalaryAdvance::class)->latest('id');
    }

    public function payrollItems(): HasMany
    {
        return $this->hasMany(PayrollItem::class)->orderByDesc('year')->orderByDesc('month');
    }

    public function managedProjects(): HasMany
    {
        return $this->hasMany(ErpProject::class, 'project_manager_id')->latest('id');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(ErpProject::class, 'erp_project_members', 'employee_id', 'project_id')
            ->withPivot(['project_role', 'assigned_at'])
            ->withTimestamps();
    }

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(ErpTask::class, 'assigned_to')->latest('id');
    }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function initials(): string
    {
        $first = strtoupper(substr((string) $this->first_name, 0, 1));
        $last = strtoupper(substr((string) $this->last_name, 0, 1));

        return $first.$last ?: 'EM';
    }

    public function employmentTypeLabel(): string
    {
        return self::EMPLOYMENT_TYPES[$this->employment_type] ?? ucfirst(str_replace('_', ' ', (string) $this->employment_type));
    }

    public function employmentStatusLabel(): string
    {
        return self::EMPLOYMENT_STATUSES[$this->employment_status] ?? ucfirst(str_replace('_', ' ', (string) $this->employment_status));
    }

    public static function generateNextCode(): string
    {
        $maxSeq = 0;

        static::query()
            ->select('employee_code')
            ->get()
            ->each(function (self $employee) use (&$maxSeq): void {
                if (preg_match('/(\d+)$/', $employee->employee_code, $matches)) {
                    $num = (int) $matches[1];
                    if ($num > $maxSeq) {
                        $maxSeq = $num;
                    }
                }
            });

        $next = $maxSeq + 1;
        do {
            $candidate = 'EMP-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $exists = static::query()->where('employee_code', $candidate)->exists();
            $next++;
        } while ($exists);

        return $candidate;
    }
}
