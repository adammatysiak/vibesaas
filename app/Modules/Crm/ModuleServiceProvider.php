<?php

namespace App\Modules\Crm;

use App\Core\Modularity\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'crm';
    }
}
