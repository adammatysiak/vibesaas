<?php

namespace App\Modules\CustomFields;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\CustomFields\Models\CustomFieldDefinition;
use App\Modules\CustomFields\Policies\CustomFieldDefinitionPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'customfields';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(CustomFieldDefinition::class, CustomFieldDefinitionPolicy::class);
    }
}
