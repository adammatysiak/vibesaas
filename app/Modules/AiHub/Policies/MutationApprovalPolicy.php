<?php

namespace App\Modules\AiHub\Policies;

use App\Models\User;
use App\Modules\AiHub\Models\MutationApproval;

class MutationApprovalPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('aihub.view') || $user->can('aihub.manage');
    }

    public function view(User $user, MutationApproval $approval): bool
    {
        return $this->viewAny($user) && $approval->tenant_id === $user->tenant_id;
    }

    public function update(User $user, MutationApproval $approval): bool
    {
        return $user->can('aihub.manage') && $approval->tenant_id === $user->tenant_id;
    }
}

