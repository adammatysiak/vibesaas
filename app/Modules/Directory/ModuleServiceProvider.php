<?php

namespace App\Modules\Directory;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\Directory\Models\Organization;
use App\Modules\Directory\Models\Tenant;
use App\Modules\Directory\Models\TenantInvitation;
use App\Modules\Directory\Policies\OrganizationPolicy;
use App\Modules\Directory\Policies\TenantInvitationPolicy;
use App\Modules\Directory\Policies\TenantPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'directory';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(Tenant::class, TenantPolicy::class);
        Gate::policy(Organization::class, OrganizationPolicy::class);
        Gate::policy(TenantInvitation::class, TenantInvitationPolicy::class);
    }
}
