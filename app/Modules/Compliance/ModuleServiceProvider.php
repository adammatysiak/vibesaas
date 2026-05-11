<?php

namespace App\Modules\Compliance;

use App\Core\Modularity\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'compliance';
    }
}
