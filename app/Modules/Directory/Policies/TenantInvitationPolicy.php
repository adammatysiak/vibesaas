<?php

namespace App\Modules\Directory\Policies;

use App\Models\User;
use App\Modules\Directory\Models\TenantInvitation;

class TenantInvitationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('directory.view') || $user->can('directory.manage');
    }

    public function view(User $user, TenantInvitation $invitation): bool
    {
        return $this->viewAny($user) && $invitation->tenant_id === $user->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('directory.manage') || $user->can('tenants.invite');
    }

    public function update(User $user, TenantInvitation $invitation): bool
    {
        return $this->create($user) && $invitation->tenant_id === $user->tenant_id;
    }

    public function delete(User $user, TenantInvitation $invitation): bool
    {
        return $this->update($user, $invitation);
    }
}
