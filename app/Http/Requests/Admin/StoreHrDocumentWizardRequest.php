<?php

namespace App\Http\Requests\Admin;

use App\Models\Hr\Employee;
use App\Models\HrDocuments\HrDocumentType;
use App\Models\HrDocuments\HrGeneratedDocument;
use App\Services\HrDocuments\TemplateVariableResolverService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreHrDocumentWizardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('hr_documents.create') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'recipient_type' => ['required', Rule::in(array_keys(HrGeneratedDocument::RECIPIENT_TYPES))],
            'employee_id' => ['nullable', 'integer', 'exists:employees,id', 'required_unless:recipient_type,general'],
            'document_type_id' => ['required', 'integer', 'exists:hr_document_types,id'],
            'template_id' => ['required', 'integer', 'exists:hr_document_templates,id'],
            'signatory_id' => ['nullable', 'integer', 'exists:hr_document_signatories,id'],
            'document_title' => ['nullable', 'string', 'max:200'],
            'issue_date' => ['required', 'date'],
            'effective_date' => ['nullable', 'date'],
            'acceptance_deadline' => ['nullable', 'date'],
            'custom_body_html' => ['nullable', 'string', 'max:100000'],
            'action' => ['required', Rule::in(['save_draft', 'submit'])],
            'overrides' => ['nullable', 'array'],
            'overrides.*' => ['nullable', 'string', 'max:8000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                if ($this->input('action') !== 'submit') {
                    return;
                }

                $docType = HrDocumentType::find($this->integer('document_type_id'));
                if (! $docType || $docType->code !== 'EMP_OFFER') {
                    return;
                }

                $employee = $this->integer('employee_id') > 0
                    ? Employee::find($this->integer('employee_id'))
                    : null;

                /** @var TemplateVariableResolverService $resolver */
                $resolver = app(TemplateVariableResolverService::class);
                $context = $resolver->buildContext($employee, null, (array) $this->input('overrides', []));

                foreach ($resolver->missingOfferFields($context) as $key => $message) {
                    $validator->errors()->add("overrides.{$key}", $message);
                }
            },
        ];
    }
}
