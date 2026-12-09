<?php

namespace App\Models\HrDocuments;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HrDocumentType extends Model
{
    use HasFactory;

    public const RECIPIENT_SCOPES = [
        'employee' => 'Employee',
        'intern' => 'Intern',
        'trainee' => 'Trainee',
        'intern_trainee' => 'Intern & Trainee',
        'all' => 'All Recipients',
    ];

    public const YEAR_MODES = [
        'calendar' => 'Calendar Year (e.g. 2026)',
        'financial' => 'Financial Year (e.g. 2026-27)',
    ];

    protected $fillable = [
        'category_id',
        'code',
        'name',
        'slug',
        'description',
        'number_prefix',
        'number_format',
        'year_mode',
        'sequence_padding',
        'recipient_scope',
        'requires_approval',
        'approval_levels',
        'is_confidential',
        'portal_visible',
        'allow_stamp',
        'default_template_id',
        'sort_order',
        'is_system',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sequence_padding' => 'integer',
            'requires_approval' => 'boolean',
            'approval_levels' => 'integer',
            'is_confidential' => 'boolean',
            'portal_visible' => 'boolean',
            'allow_stamp' => 'boolean',
            'sort_order' => 'integer',
            'is_system' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(HrDocumentCategory::class, 'category_id');
    }

    public function templates(): HasMany
    {
        return $this->hasMany(HrDocumentTemplate::class, 'document_type_id')->orderByDesc('is_default')->orderBy('name');
    }

    public function defaultTemplate(): BelongsTo
    {
        return $this->belongsTo(HrDocumentTemplate::class, 'default_template_id');
    }

    public function numberSequences(): HasMany
    {
        return $this->hasMany(HrDocumentNumberSequence::class, 'document_type_id');
    }

    public function generatedDocuments(): HasMany
    {
        return $this->hasMany(HrGeneratedDocument::class, 'document_type_id');
    }
}
