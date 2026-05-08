<?php

namespace App\Core\Rbac;

use App\Models\User;

class FeatureGate
{
    public function allows(User $user, string $feature): bool
    {
        return $user->can($feature) || (bool) data_get($user->tenant?->getAttribute('features'), $feature, false);
    }
}
