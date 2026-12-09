<?php

namespace App\Http\Requests\Admin;

use App\Models\HrDocuments\HrGeneratedDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOfferAcceptanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('hr_documents.approve') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'acceptance_status' => ['required', Rule::in(array_keys(HrGeneratedDocument::ACCEPTANCE_STATUSES))],
            'acceptance_remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
