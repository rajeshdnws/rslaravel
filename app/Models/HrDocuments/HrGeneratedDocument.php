<?php

namespace App\Models\HrDocuments;

use App\Models\Hr\Employee;
use App\Models\Security\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class HrGeneratedDocument extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_UNDER_REVIEW = 'under_review';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_ISSUED = 'issued';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_SUPERSEDED = 'superseded';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Draft',
        self::STATUS_SUBMITTED => 'Submitted',
        self::STATUS_UNDER_REVIEW => 'Under Review',
        self::STATUS_APPROVED => 'Approved',
        self::STATUS_ISSUED => 'Issued',
        self::STATUS_REJECTED => 'Rejected',
        self::STATUS_CANCELLED => 'Cancelled',
        self::STATUS_SUPERSEDED => 'Superseded',
    ];

    public const ACCEPTANCE_DRAFT = 'draft';
    public const ACCEPTANCE_PENDING = 'pending_approval';
    public const ACCEPTANCE_SENT = 'sent';
    public const ACCEPTANCE_ACCEPTED = 'accepted';
    public const ACCEPTANCE_REJECTED = 'rejected';
    public const ACCEPTANCE_EXPIRED = 'expired';
    public const ACCEPTANCE_WITHDRAWN = 'withdrawn';

    public const ACCEPTANCE_STATUSES = [
        self::ACCEPTANCE_DRAFT => 'Draft',
        self::ACCEPTANCE_PENDING => 'Pending Approval',
        self::ACCEPTANCE_SENT => 'Sent',
        self::ACCEPTANCE_ACCEPTED => 'Accepted',
        self::ACCEPTANCE_REJECTED => 'Rejected',
        self::ACCEPTANCE_EXPIRED => 'Expired',
        self::ACCEPTANCE_WITHDRAWN => 'Withdrawn',
    ];

    public const RECIPIENT_TYPES = [
        'employee' => 'Employee',
        'intern' => 'Intern',
        'trainee' => 'Trainee',
        'general' => 'General Recipient',
    ];

    protected $fillable = [
        'document_number',
        'document_title',
        'category_id',
        'document_type_id',
        'template_id',
        'template_version_id',
        'signatory_id',
        'recipient_type',
        'employee_id',
        'recipient_name',
        'recipient_email',
        'recipient_code',
        'status',
        'is_confidential',
        'portal_visible',
        'issue_date',
        'effective_date',
        'acceptance_status',
        'acceptance_deadline',
        'accepted_at',
        'acceptance_remarks',
        'acceptance_updated_by',
        'payload_json',
        'rendered_subject',
        'rendered_body_html',
        'pdf_path',
        'pdf_filename',
        'pdf_size',
        'pdf_checksum_sha256',
        'superseded_by_document_id',
        'supersedes_document_id',
        'revision_number',
        'prepared_by',
        'submitted_at',
        'approved_by',
        'approved_at',
        'issued_by',
        'issued_at',
        'sent_at',
        'rejected_by',
        'rejected_at',
        'rejection_reason',
        'cancelled_by',
        'cancelled_at',
        'cancellation_reason',
        'emailed_at',
        'emailed_by',
    ];

    protected function casts(): array
    {
        return [
            'is_confidential' => 'boolean',
            'portal_visible' => 'boolean',
            'issue_date' => 'date',
            'effective_date' => 'date',
            'acceptance_deadline' => 'date',
            'accepted_at' => 'datetime',
            'payload_json' => 'array',
            'pdf_size' => 'integer',
            'revision_number' => 'integer',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'issued_at' => 'datetime',
            'sent_at' => 'datetime',
            'rejected_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'emailed_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(HrDocumentCategory::class, 'category_id');
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(HrDocumentType::class, 'document_type_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(HrDocumentTemplate::class, 'template_id');
    }

    public function templateVersion(): BelongsTo
    {
        return $this->belongsTo(HrDocumentTemplateVersion::class, 'template_version_id');
    }

    public function signatory(): BelongsTo
    {
        return $this->belongsTo(HrDocumentSignatory::class, 'signatory_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function preparer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prepared_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function rejector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function supersededBy(): BelongsTo
    {
        return $this->belongsTo(self::class, 'superseded_by_document_id');
    }

    public function supersedes(): BelongsTo
    {
        return $this->belongsTo(self::class, 'supersedes_document_id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(HrDocumentApproval::class, 'document_id')->orderBy('acted_at')->orderBy('id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(HrDocumentRevision::class, 'document_id')->orderByDesc('revision_number');
    }

    public function auditLogs(): MorphMany
    {
        return $this->morphMany(AuditLog::class, 'auditable')->latest('created_at')->latest('id');
    }

    public function acceptanceUpdater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acceptance_updated_by');
    }

    public function isEditable(): bool
    {
        return ! $this->isAccepted() && in_array($this->status, [self::STATUS_DRAFT, self::STATUS_REJECTED], true);
    }

    public function isIssued(): bool
    {
        return $this->status === self::STATUS_ISSUED;
    }

    public function isAccepted(): bool
    {
        return $this->acceptance_status === self::ACCEPTANCE_ACCEPTED;
    }

    public function acceptanceStatusLabel(): string
    {
        if (! $this->acceptance_status) {
            return 'Not Applicable';
        }

        if ($this->acceptance_status === 'pending') {
            return 'Pending Approval';
        }
        if ($this->acceptance_status === 'declined') {
            return 'Rejected';
        }

        return self::ACCEPTANCE_STATUSES[$this->acceptance_status] ?? ucfirst($this->acceptance_status);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }
}
