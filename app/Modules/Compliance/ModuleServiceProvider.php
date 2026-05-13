<?php

namespace App\Modules\Compliance;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\Compliance\Models\ActivityLog;
use App\Modules\Compliance\Models\ConsentLog;
use App\Modules\Compliance\Policies\ComplianceModelPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'compliance';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(ActivityLog::class, ComplianceModelPolicy::class);
        Gate::policy(ConsentLog::class, ComplianceModelPolicy::class);
    }
}
