<?php

namespace App\Core\Events;

use App\Modules\Webhooks\Models\OutboxEvent;

class Outbox
{
    /**
     * @param  array<string,mixed>  $payload
     */
    public function record(string $type, array $payload, ?string $tenantId = null): OutboxEvent
    {
        return OutboxEvent::query()->create(['tenant_id' => $tenantId, 'type' => $type, 'payload' => $payload, 'status' => 'pending']);
    }
}
