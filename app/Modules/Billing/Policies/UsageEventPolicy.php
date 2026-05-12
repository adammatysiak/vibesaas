<?php

namespace App\Modules\Billing\Policies;

use App\Models\User;
use App\Modules\Billing\Models\UsageEvent;

class UsageEventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('billing.view') || $user->can('billing.manage');
    }

    public function view(User $user, UsageEvent $event): bool
    {
        return $this->viewAny($user) && $event->tenant_id === $user->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('billing.manage') || $user->can('billing.usage.ingest');
    }
}
