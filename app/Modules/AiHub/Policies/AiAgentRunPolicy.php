<?php

namespace App\Modules\AiHub\Policies;

use App\Models\User;
use App\Modules\AiHub\Models\AiAgentRun;

class AiAgentRunPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('aihub.view') || $user->can('aihub.manage');
    }

    public function view(User $user, AiAgentRun $run): bool
    {
        return $this->viewAny($user) && $run->tenant_id === $user->tenant_id;
    }
}

