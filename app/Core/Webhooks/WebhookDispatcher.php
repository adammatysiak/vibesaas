<?php

namespace App\Core\Webhooks;

use App\Jobs\DeliverWebhook;
use App\Modules\Webhooks\Models\WebhookDelivery;
use App\Modules\Webhooks\Services\WebhookRegistry;

/**
 * Stages a webhook delivery row per matching endpoint and queues a delivery job.
 *
 * The signature header is the HMAC-SHA256 of the canonical JSON payload, computed once
 * here against each endpoint's secret so it survives queue serialisation without
 * recomputation drift.
 */
class WebhookDispatcher
{
    public function __construct(
        private readonly WebhookRegistry $registry,
        private readonly HmacSigner $signer,
    ) {}

    /**
     * @param  array<array-key,mixed>  $payload
     * @return list<WebhookDelivery>
     */
    public function dispatch(string $event, array $payload, ?string $tenantId = null): array
    {
        $body = json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return array_values(collect($this->registry->enabledFor($event))
            ->filter(function ($endpoint) use ($tenantId): bool {
                if ($tenantId === null) {
                    return true;
                }

                $endpointTenantId = $endpoint->getAttribute('tenant_id');

                return is_string($endpointTenantId) && $endpointTenantId === $tenantId;
            })
            ->map(function ($endpoint) use ($event, $payload, $body) {
                $secret = $endpoint->data['secret'] ?? '';
                $delivery = WebhookDelivery::query()->create([
                    'tenant_id' => $endpoint->getAttribute('tenant_id'),
                    'endpoint_id' => $endpoint->id,
                    'event' => $event,
                    'payload' => $payload,
                    'signature' => $this->signer->sign($body, $secret),
                    'status' => 'pending',
                    'available_at' => now(),
                ]);
                DeliverWebhook::dispatch($delivery->id);

                return $delivery;
            })
            ->values()
            ->all());
    }
}
