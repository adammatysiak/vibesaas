<?php

namespace App\Modules\Oms;

use App\Core\Modularity\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'oms';
    }
}
