<?php

namespace App\Modules\Webhooks\Services;

use App\Core\Tenancy\TenantContext;
use App\Modules\Webhooks\Models\WebhookInboundEvent;

class InboundWebhookRecorder
{
    /**
     * @param  array<string,mixed>  $payload
     * @param  array<string,mixed>  $data
     */
    public function record(
        string $event,
        array $payload,
        ?string $signature = null,
        string $source = 'inbound',
        array $data = [],
    ): WebhookInboundEvent {
        return WebhookInboundEvent::query()->create([
            'tenant_id' => app(TenantContext::class)->id(),
            'name' => $event,
            'status' => 'received',
            'signature' => $signature,
            'received_at' => now(),
            'payload' => $payload,
            'data' => array_merge($data, ['source' => $source]),
        ]);
    }

    /**
     * @param  array<string,mixed>  $data
     */
    public function markProcessed(WebhookInboundEvent $event, string $status = 'processed', array $data = []): WebhookInboundEvent
    {
        $existingData = [];
        $rawData = $event->getAttribute('data');
        if (is_array($rawData)) {
            $existingData = $rawData;
        } elseif (is_string($rawData)) {
            $decodedData = json_decode($rawData, true);
            if (is_array($decodedData)) {
                $existingData = $decodedData;
            }
        }

        $event->update([
            'status' => $status,
            'processed_at' => now(),
            'data' => array_merge($existingData, $data),
        ]);

        return $event->refresh();
    }
}
