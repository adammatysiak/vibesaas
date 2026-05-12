<?php

namespace App\Modules\Directory\Policies;

use App\Models\User;
use App\Modules\Directory\Models\Tenant;

class TenantPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('directory.view') || $user->can('directory.manage');
    }

    public function view(User $user, Tenant $tenant): bool
    {
        return $this->viewAny($user)
            && ($user->tenant_id === $tenant->getKey() || $user->tenants()->whereKey($tenant->getKey())->exists() || $user->can('directory.manage'));
    }

    public function create(User $user): bool
    {
        return $user->can('directory.manage');
    }

    public function update(User $user, Tenant $tenant): bool
    {
        return $user->can('directory.manage') && $this->view($user, $tenant);
    }

    public function delete(User $user, Tenant $tenant): bool
    {
        return $this->update($user, $tenant);
    }
}
