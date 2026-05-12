<?php

namespace App\Modules\Notifications;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\Notifications\Models\NotificationRoute;
use App\Modules\Notifications\Policies\NotificationsModelPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'notifications';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(NotificationRoute::class, NotificationsModelPolicy::class);
    }
}
