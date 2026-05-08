<?php

namespace App\Modules\Notifications\Services;

use App\Core\Tenancy\TenantContext;
use App\Modules\Notifications\Models\NotificationRoute;

class NotificationRouter
{
    public function routesFor(string $event): array
    {
        return NotificationRoute::query()
            ->where('tenant_id', app(TenantContext::class)->id())
            ->where('status', $event)
            ->get()
            ->pluck('data')
            ->all();
    }
}
