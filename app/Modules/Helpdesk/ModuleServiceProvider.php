<?php

namespace App\Modules\Helpdesk;

use App\Core\Modularity\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'helpdesk';
    }
}
