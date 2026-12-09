<?php

namespace App\Policies;

use App\Models\HrDocuments\HrGeneratedDocument;
use App\Models\User;

class HrDocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('hr_documents.view') || $user->hasPermission('hr_documents.view_own');
    }

    public function view(User $user, HrGeneratedDocument $document): bool
    {
        if ($this->isOwnIssuedDocument($user, $document)) {
            return true;
        }

        if (! $user->hasPermission('hr_documents.view')) {
            return false;
        }

        if ($document->is_confidential && ! $user->hasPermission('hr_documents.view_confidential')) {
            return false;
        }

        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('hr_documents.create');
    }

    public function update(User $user, HrGeneratedDocument $document): bool
    {
        if (! $document->isEditable()) {
            return false;
        }

        if ($document->is_confidential && ! $user->hasPermission('hr_documents.view_confidential')) {
            return false;
        }

        return $user->hasPermission('hr_documents.create')
            && ($document->prepared_by === $user->id || $user->hasPermission('hr_documents.approve') || $user->hasPermission('hr_documents.manage'));
    }

    public function submit(User $user, HrGeneratedDocument $document): bool
    {
        return $this->update($user, $document);
    }

    public function approve(User $user, HrGeneratedDocument $document): bool
    {
        if ($document->is_confidential && ! $user->hasPermission('hr_documents.view_confidential')) {
            return false;
        }

        return $user->hasPermission('hr_documents.approve');
    }

    public function issue(User $user, HrGeneratedDocument $document): bool
    {
        if ($document->is_confidential && ! $user->hasPermission('hr_documents.view_confidential')) {
            return false;
        }

        return $user->hasPermission('hr_documents.issue');
    }

    public function cancel(User $user, HrGeneratedDocument $document): bool
    {
        if ($document->is_confidential && ! $user->hasPermission('hr_documents.view_confidential')) {
            return false;
        }

        return $user->hasPermission('hr_documents.manage');
    }

    public function revise(User $user, HrGeneratedDocument $document): bool
    {
        if ($document->is_confidential && ! $user->hasPermission('hr_documents.view_confidential')) {
            return false;
        }

        return $user->hasPermission('hr_documents.create') && $document->isIssued();
    }

    public function viewOwn(User $user, HrGeneratedDocument $document): bool
    {
        return $this->isOwnIssuedDocument($user, $document);
    }

    public function downloadPdf(User $user, HrGeneratedDocument $document): bool
    {
        return $this->view($user, $document);
    }

    private function isOwnIssuedDocument(User $user, HrGeneratedDocument $document): bool
    {
        return $user->hasPermission('hr_documents.view_own')
            && $document->isIssued()
            && $document->portal_visible
            && $user->employee !== null
            && $document->employee_id === $user->employee->id;
    }
}
