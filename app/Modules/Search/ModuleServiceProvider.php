<?php

namespace App\Modules\Search;

use App\Core\Modularity\BaseModuleServiceProvider;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'search';
    }
}
