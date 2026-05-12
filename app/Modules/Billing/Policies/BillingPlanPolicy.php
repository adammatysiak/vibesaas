<?php

namespace App\Modules\Billing\Policies;

use App\Models\User;
use App\Modules\Billing\Models\BillingPlan;

class BillingPlanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('billing.view') || $user->can('billing.manage');
    }

    public function view(User $user, BillingPlan $plan): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->can('billing.manage');
    }

    public function update(User $user, BillingPlan $plan): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, BillingPlan $plan): bool
    {
        return $this->create($user);
    }
}
