<?php

namespace App\Models\HrDocuments;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HrDocumentTemplateVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_id',
        'version_number',
        'subject_line',
        'header_html',
        'body_html',
        'footer_html',
        'custom_css',
        'optional_fields_schema',
        'available_variables',
        'conditional_blocks',
        'change_notes',
        'is_published',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'version_number' => 'integer',
            'optional_fields_schema' => 'array',
            'available_variables' => 'array',
            'conditional_blocks' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(HrDocumentTemplate::class, 'template_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
