<?php

namespace App\Modules\Billing;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\Billing\Console\Commands\ReportUsageEventsCommand;
use App\Modules\Billing\Models\BillingMeter;
use App\Modules\Billing\Models\BillingPlan;
use App\Modules\Billing\Models\UsageEvent;
use App\Modules\Billing\Policies\BillingMeterPolicy;
use App\Modules\Billing\Policies\BillingPlanPolicy;
use App\Modules\Billing\Policies\UsageEventPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'billing';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(BillingPlan::class, BillingPlanPolicy::class);
        Gate::policy(BillingMeter::class, BillingMeterPolicy::class);
        Gate::policy(UsageEvent::class, UsageEventPolicy::class);

        if ($this->app->runningInConsole()) {
            $this->commands([ReportUsageEventsCommand::class]);
        }
    }
}
