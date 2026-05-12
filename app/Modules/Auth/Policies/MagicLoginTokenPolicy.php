<?php

namespace App\Modules\Auth\Policies;

use App\Models\User;
use App\Modules\Auth\Models\MagicLoginToken;

class MagicLoginTokenPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('auth.manage');
    }

    public function view(User $user, MagicLoginToken $token): bool
    {
        return $user->can('auth.manage')
            && ($token->tenant_id === null || $token->tenant_id === $user->tenant_id);
    }

    public function delete(User $user, MagicLoginToken $token): bool
    {
        return $this->view($user, $token);
    }
}
