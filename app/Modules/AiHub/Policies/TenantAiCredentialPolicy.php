<?php

namespace App\Modules\AiHub\Policies;

use App\Models\User;
use App\Modules\AiHub\Models\TenantAiCredential;

class TenantAiCredentialPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('aihub.view') || $user->can('aihub.manage');
    }

    public function view(User $user, TenantAiCredential $credential): bool
    {
        return $this->viewAny($user) && $credential->tenant_id === $user->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('aihub.manage');
    }

    public function update(User $user, TenantAiCredential $credential): bool
    {
        return $this->create($user) && $credential->tenant_id === $user->tenant_id;
    }

    public function delete(User $user, TenantAiCredential $credential): bool
    {
        return $this->update($user, $credential);
    }
}

