<?php

namespace App\Modules\Webhooks;

use App\Core\Modularity\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'webhooks';
    }
}
