<?php

namespace App\Models\Hr;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeDocument extends Model
{
    use HasFactory;

    public const DOCUMENT_TYPES = [
        'id_proof' => 'Government ID Proof',
        'pan_card' => 'PAN Card',
        'aadhaar_card' => 'Aadhaar Card',
        'offer_letter' => 'Offer Letter',
        'appointment_letter' => 'Appointment Letter',
        'nda' => 'NDA / Agreement',
        'experience_letter' => 'Experience Letter',
        'education_certificate' => 'Education Certificate',
        'bank_proof' => 'Bank Proof / Cancelled Cheque',
        'other' => 'Other Document',
    ];

    protected $fillable = [
        'employee_id',
        'title',
        'document_type',
        'file_path',
        'original_filename',
        'mime_type',
        'file_size',
        'issue_date',
        'expiry_date',
        'is_verified',
        'notes',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'expiry_date' => 'date',
            'is_verified' => 'boolean',
            'file_size' => 'integer',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function typeLabel(): string
    {
        return self::DOCUMENT_TYPES[$this->document_type] ?? ucfirst(str_replace('_', ' ', (string) $this->document_type));
    }

    public function formattedSize(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return $bytes.' B';
    }
}
