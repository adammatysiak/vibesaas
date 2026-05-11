<?php

namespace App\Modules\Shipping;

use App\Core\Modularity\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'shipping';
    }
}
