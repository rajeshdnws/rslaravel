<?php

namespace App\Models\HrDocuments;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class HrDocumentTemplate extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'document_type_id',
        'signatory_id',
        'code',
        'name',
        'description',
        'page_size',
        'orientation',
        'is_default',
        'requires_approval',
        'approval_levels',
        'show_logo',
        'show_header',
        'show_footer',
        'show_stamp',
        'active_version_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
            'requires_approval' => 'boolean',
            'approval_levels' => 'integer',
            'show_logo' => 'boolean',
            'show_header' => 'boolean',
            'show_footer' => 'boolean',
            'show_stamp' => 'boolean',
            'is_active' => 'boolean',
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

    public function signatory(): BelongsTo
    {
        return $this->belongsTo(HrDocumentSignatory::class, 'signatory_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(HrDocumentTemplateVersion::class, 'template_id')->orderByDesc('version_number');
    }

    public function activeVersion(): BelongsTo
    {
        return $this->belongsTo(HrDocumentTemplateVersion::class, 'active_version_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function generatedDocuments(): HasMany
    {
        return $this->hasMany(HrGeneratedDocument::class, 'template_id');
    }

    public function resolvedRequiresApproval(): bool
    {
        if ($this->requires_approval !== null) {
            return (bool) $this->requires_approval;
        }

        return (bool) ($this->documentType?->requires_approval ?? true);
    }

    public function resolvedApprovalLevels(): int
    {
        return max(1, (int) ($this->approval_levels ?? $this->documentType?->approval_levels ?? 1));
    }
}
