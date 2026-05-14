<?php

namespace App\Modules\Shipping\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ShippingModelPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('shipping.view') || $user->can('shipping.manage');
    }

    public function view(User $user, Model $record): bool
    {
        return $this->viewAny($user) && (string) $record->getAttribute('tenant_id') === (string) $user->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('shipping.manage');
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
