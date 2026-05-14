<?php

namespace App\Modules\Oms\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class OmsModelPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('oms.view') || $user->can('oms.manage');
    }

    public function view(User $user, Model $record): bool
    {
        return $this->viewAny($user) && (string) $record->getAttribute('tenant_id') === (string) $user->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('oms.manage');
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
