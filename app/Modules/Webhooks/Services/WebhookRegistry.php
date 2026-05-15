<?php

namespace App\Modules\Webhooks\Services;

use App\Modules\Webhooks\Models\WebhookEndpoint;

class WebhookRegistry
{
    /**
     * @return list<WebhookEndpoint>
     */
    public function enabledFor(string $event): array
    {
        return array_values(WebhookEndpoint::query()
            ->where('status', 'enabled')
            ->whereJsonContains('data->events', $event)
            ->get()
            ->all());
    }
}
