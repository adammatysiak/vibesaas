<?php

namespace App\Core\Audit;

use App\Core\Tenancy\TenantContext;
use App\Modules\Compliance\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public function log(string $event, array $properties = []): ActivityLog
    {
        foreach (['password', 'token', 'secret', 'api_key'] as $key) {
            if (array_key_exists($key, $properties)) {
                $properties[$key] = '[redacted]';
            }
        }

        return ActivityLog::query()->create(['tenant_id' => app(TenantContext::class)->id(), 'user_id' => Auth::id(), 'event' => $event, 'properties' => $properties, 'hash' => hash('sha256', $event.json_encode($properties).microtime(true))]);
    }
}
