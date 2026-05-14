<?php

namespace App\Modules\Compliance\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ComplianceModelPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('compliance.view') || $user->can('compliance.manage');
    }

    public function view(User $user, Model $record): bool
    {
        return $this->viewAny($user) && (string) $record->getAttribute('tenant_id') === (string) $user->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('compliance.manage');
    }

    public function update(User $user, Model $record): bool
    {
        return $this->create($user) && (string) $record->getAttribute('tenant_id') === (string) $user->tenant_id;
    }

    public function delete(User $user, Model $record): bool
    {
        return $this->update($user, $record);
    }
}
