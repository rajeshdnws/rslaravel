<?php

namespace App\Models\HrDocuments;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HrDocumentCategory extends Model
{
    use HasFactory;

    public const CODE_EMPLOYEE = 'employee';
    public const CODE_INTERNSHIP_TRAINEE = 'internship_trainee';
    public const CODE_GENERAL_HR = 'general_hr';

    protected $fillable = [
        'code',
        'name',
        'slug',
        'description',
        'recipient_scope',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function documentTypes(): HasMany
    {
        return $this->hasMany(HrDocumentType::class, 'category_id')->orderBy('sort_order')->orderBy('name');
    }

    public function templates(): HasMany
    {
        return $this->hasMany(HrDocumentTemplate::class, 'category_id')->orderBy('name');
    }

    public function generatedDocuments(): HasMany
    {
        return $this->hasMany(HrGeneratedDocument::class, 'category_id');
    }
}
