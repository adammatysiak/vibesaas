<?php

namespace App\Providers;

use App\Core\Rbac\FeatureGate;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class RbacServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(FeatureGate::class);
    }

    public function boot(): void
    {
        Gate::before(function (?User $user): ?bool {
            if ($user !== null && $user->hasRole(FeatureGate::SUPER_ADMIN_ROLE)) {
                return true;
            }

            return null;
        });
    }
}
