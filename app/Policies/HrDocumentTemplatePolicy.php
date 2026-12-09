<?php

namespace App\Policies;

use App\Models\HrDocuments\HrDocumentTemplate;
use App\Models\User;

class HrDocumentTemplatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('hr_documents.templates') || $user->hasPermission('hr_documents.create');
    }

    public function view(User $user, HrDocumentTemplate $template): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('hr_documents.templates');
    }

    public function update(User $user, HrDocumentTemplate $template): bool
    {
        return $user->hasPermission('hr_documents.templates');
    }

    public function delete(User $user, HrDocumentTemplate $template): bool
    {
        return $user->hasPermission('hr_documents.templates');
    }
}
