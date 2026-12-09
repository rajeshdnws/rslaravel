<?php

namespace App\Models\HrDocuments;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HrDocumentRevision extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'revision_number',
        'replacement_document_id',
        'reason',
        'snapshot_html',
        'snapshot_payload',
        'pdf_path',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'revision_number' => 'integer',
            'snapshot_payload' => 'array',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(HrGeneratedDocument::class, 'document_id');
    }

    public function replacementDocument(): BelongsTo
    {
        return $this->belongsTo(HrGeneratedDocument::class, 'replacement_document_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
