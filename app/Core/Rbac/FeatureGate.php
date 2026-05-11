<?php

namespace App\Core\Rbac;

use App\Core\Tenancy\TenantContext;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Tenant-aware feature + permission gate.
 *
 *  - `allows($ability, $user = null)` checks the per-tenant feature flag map (tenants.features)
 *    first, then falls back to Laravel's Gate (which spatie/permission registers role/permission
 *    abilities into).
 *  - `feature($key)` checks only the tenant-flag layer.
 *  - The super-admin role bypass is wired in RbacServiceProvider via `Gate::before`.
 */
class FeatureGate
{
    public const SUPER_ADMIN_ROLE = 'super-admin';

    public function allows(string $ability, ?User $user = null): bool
    {
        if ($this->feature($ability)) {
            return true;
        }

        $user = $user ?? Auth::user();
        if ($user === null) {
            return false;
        }

        return $user->can($ability);
    }

    public function denies(string $ability, ?User $user = null): bool
    {
        return ! $this->allows($ability, $user);
    }

    public function feature(string $key): bool
    {
        $tenant = app(TenantContext::class)->get();
        if ($tenant === null) {
            return false;
        }

        $features = $tenant->getAttribute('features') ?? [];
        if (is_array($features) && array_key_exists($key, $features)) {
            return (bool) $features[$key];
        }

        return (bool) data_get($features, $key, false);
    }

    public function userHas(User $user, string $permission): bool
    {
        return $user->can($permission);
    }
}
