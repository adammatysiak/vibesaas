<?php

namespace App\Modules\Billing\Policies;

use App\Models\User;
use App\Modules\Billing\Models\BillingMeter;

class BillingMeterPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('billing.view') || $user->can('billing.manage');
    }

    public function view(User $user, BillingMeter $meter): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->can('billing.manage');
    }

    public function update(User $user, BillingMeter $meter): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, BillingMeter $meter): bool
    {
        return $this->create($user);
    }
}
