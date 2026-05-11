<?php

namespace App\Core\Tenancy;

use App\Modules\Directory\Models\Tenant;

/**
 * Trait for queued jobs that must run inside a tenant. Captures the current tenant id at
 * dispatch time and rebinds it onto TenantContext + RlsBootstrapper when the worker handles
 * the job, so global scopes and RLS continue to work the same as in the originating request.
 */
trait TenantAwareJob
{
    public ?string $tenantId = null;

    public function captureTenant(): void
    {
        $this->tenantId ??= app(TenantContext::class)->id();
    }

    public function restoreTenant(): void
    {
        if ($this->tenantId === null) {
            return;
        }

        $tenant = Tenant::query()->withoutGlobalScopes()->find($this->tenantId);
        app(TenantContext::class)->set($tenant);
        app(RlsBootstrapper::class)->apply($this->tenantId);
    }
}
