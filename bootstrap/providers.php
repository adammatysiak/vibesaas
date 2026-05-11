<?php

use App\Core\Events\CoreEventsServiceProvider;
use App\Core\Modularity\ModuleServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\FortifyServiceProvider;
use App\Providers\RbacServiceProvider;

return [
    AppServiceProvider::class,
    FortifyServiceProvider::class,
    RbacServiceProvider::class,
    CoreEventsServiceProvider::class,
    ModuleServiceProvider::class,
    AdminPanelProvider::class,
];
