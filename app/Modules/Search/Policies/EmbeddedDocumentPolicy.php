<?php

namespace App\Modules\Search\Policies;

use App\Models\User;
use App\Modules\Search\Models\EmbeddedDocument;

class EmbeddedDocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('search.view') || $user->can('search.manage');
    }

    public function view(User $user, EmbeddedDocument $document): bool
    {
        return $this->viewAny($user) && $document->tenant_id === $user->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('search.manage');
    }

    public function update(User $user, EmbeddedDocument $document): bool
    {
        return $this->create($user) && $document->tenant_id === $user->tenant_id;
    }

    public function delete(User $user, EmbeddedDocument $document): bool
    {
        return $this->update($user, $document);
    }
}

