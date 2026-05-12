<?php

namespace App\Modules\Directory\Services;

use App\Core\Tenancy\TenantContext;
use App\Models\User;
use App\Modules\Directory\Models\Tenant;

class TenantSwitcher
{
    public function switch(User $user, Tenant $tenant): void
    {
        $hasMembership = $user->tenant_id === $tenant->getKey()
            || $user->tenants()->whereKey($tenant->getKey())->exists();
        $canOverride = $user->can('tenants.switch') || $user->can('directory.manage');

        abort_unless($hasMembership || $canOverride, 403);

        $user->tenants()->syncWithoutDetaching([$tenant->getKey()]);
        $user->forceFill(['tenant_id' => $tenant->getKey()])->save();

        app(TenantContext::class)->set($tenant);
        session(['tenant_id' => $tenant->getKey()]);
    }
}
