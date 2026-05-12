<?php

namespace App\Modules\Crm;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\Crm\Models\Activity;
use App\Modules\Crm\Models\Company;
use App\Modules\Crm\Models\Contact;
use App\Modules\Crm\Models\Deal;
use App\Modules\Crm\Models\Pipeline;
use App\Modules\Crm\Policies\CrmModelPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'crm';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(Contact::class, CrmModelPolicy::class);
        Gate::policy(Company::class, CrmModelPolicy::class);
        Gate::policy(Deal::class, CrmModelPolicy::class);
        Gate::policy(Pipeline::class, CrmModelPolicy::class);
        Gate::policy(Activity::class, CrmModelPolicy::class);
    }
}
