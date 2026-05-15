<?php

namespace App\Jobs;

use App\Modules\Webhooks\Models\WebhookDelivery;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

/**
 * Delivers a staged webhook with exponential backoff. After {@see self::MAX_ATTEMPTS}
 * unsuccessful attempts the delivery is marked `dead` so it stays surfaced in the DLQ
 * UI until an operator replays or discards it.
 */
class DeliverWebhook implements ShouldQueue
{
    use Queueable;

    private const MAX_ATTEMPTS = 6;

    public int $tries = self::MAX_ATTEMPTS;

    public function __construct(public int $deliveryId) {}

    public function handle(): void
    {
        $delivery = WebhookDelivery::withoutGlobalScopes()->find($this->deliveryId);
        if (! $delivery || in_array($delivery->status, ['delivered', 'dead'], true)) {
            return;
        }

        $endpoint = $delivery->endpoint()->withoutGlobalScopes()->first();
        $endpointData = $endpoint?->getAttribute('data');
        $url = is_array($endpointData) ? ($endpointData['url'] ?? null) : null;
        if (! is_string($url) || $url === '') {
            $delivery->forceFill(['status' => 'dead', 'last_error' => 'endpoint url missing'])->save();

            return;
        }

        $body = json_encode($delivery->payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $delivery->forceFill(['attempts' => $delivery->attempts + 1])->save();

        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'X-Vibesaas-Event' => $delivery->event,
                    'X-Vibesaas-Delivery' => (string) $delivery->id,
                    'X-Vibesaas-Signature' => 'sha256='.$delivery->signature,
                ])
                ->withBody($body, 'application/json')
                ->post($url);

            if ($response->successful()) {
                $delivery->forceFill([
                    'status' => 'delivered',
                    'response_status' => $response->status(),
                    'response_body' => substr((string) $response->body(), 0, 4000),
                    'delivered_at' => now(),
                    'last_error' => null,
                ])->save();

                return;
            }

            $this->scheduleRetry($delivery, "HTTP {$response->status()}", $response->status(), $response->body());
        } catch (\Throwable $e) {
            $this->scheduleRetry($delivery, $e->getMessage(), null, null);
        }
    }

    private function scheduleRetry(WebhookDelivery $delivery, string $error, ?int $status, ?string $body): void
    {
        $attempts = $delivery->attempts;
        if ($attempts >= self::MAX_ATTEMPTS) {
            $delivery->forceFill([
                'status' => 'dead',
                'response_status' => $status,
                'response_body' => $body ? substr($body, 0, 4000) : null,
                'last_error' => $error,
            ])->save();

            return;
        }

        $delay = min(3600, 30 * (2 ** $attempts));
        $delivery->forceFill([
            'status' => 'failed',
            'response_status' => $status,
            'response_body' => $body ? substr($body, 0, 4000) : null,
            'last_error' => $error,
            'available_at' => now()->addSeconds($delay),
        ])->save();

        self::dispatch($delivery->id)->delay($delay);
    }
}
