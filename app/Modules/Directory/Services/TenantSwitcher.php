<?php

namespace App\Modules\Directory\Services;

use App\Core\Tenancy\TenantContext;
use App\Models\User;
use App\Modules\Directory\Models\Tenant;

class TenantSwitcher
{
    public function switch(User $user, Tenant $tenant): void
    {
        abort_unless($user->tenant_id === $tenant->getKey() || $user->can('tenants.switch'), 403);

        app(TenantContext::class)->set($tenant);
        session(['tenant_id' => $tenant->getKey()]);
    }
}
