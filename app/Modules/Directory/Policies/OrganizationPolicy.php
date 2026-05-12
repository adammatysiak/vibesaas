<?php

namespace App\Modules\Directory\Policies;

use App\Models\User;
use App\Modules\Directory\Models\Organization;

class OrganizationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('directory.view') || $user->can('directory.manage');
    }

    public function view(User $user, Organization $organization): bool
    {
        return $this->viewAny($user) && $organization->tenant_id === $user->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('directory.manage');
    }

    public function update(User $user, Organization $organization): bool
    {
        return $user->can('directory.manage') && $organization->tenant_id === $user->tenant_id;
    }

    public function delete(User $user, Organization $organization): bool
    {
        return $this->update($user, $organization);
    }
}
