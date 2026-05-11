<?php

use App\Core\Tenancy\TenantContext;
use App\Core\Webhooks\HmacSigner;
use App\Core\Webhooks\WebhookDispatcher;
use App\Jobs\DeliverWebhook;
use App\Modules\Directory\Models\Tenant;
use App\Modules\Webhooks\Models\WebhookDelivery;
use App\Modules\Webhooks\Models\WebhookEndpoint;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

beforeEach(function (): void {
    $this->tenant = Tenant::query()->create([
        'id' => (string) Str::uuid(),
        'name' => 'Acme',
        'slug' => 'acme',
    ]);
    app(TenantContext::class)->set($this->tenant);
});

it('stages a signed delivery row per matching endpoint and queues the delivery job', function () {
    Queue::fake();

    $endpoint = WebhookEndpoint::query()->create([
        'name' => 'test endpoint',
        'status' => 'enabled',
        'data' => [
            'url' => 'https://hook.test/sink',
            'secret' => 's3cret',
            'events' => ['order.shipped'],
        ],
    ]);

    $deliveries = app(WebhookDispatcher::class)->dispatch('order.shipped', ['order_id' => 1]);

    expect($deliveries)->toHaveCount(1)
        ->and($deliveries[0]->endpoint_id)->toBe($endpoint->id)
        ->and($deliveries[0]->signature)->toBe(app(HmacSigner::class)->sign(
            json_encode(['order_id' => 1], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            's3cret',
        ));

    Queue::assertPushed(DeliverWebhook::class);
});

it('marks a delivery delivered on a 2xx response', function () {
    Http::fake(['hook.test/*' => Http::response('ok', 200)]);

    $endpoint = WebhookEndpoint::query()->create([
        'name' => 'sink',
        'status' => 'enabled',
        'data' => ['url' => 'https://hook.test/sink', 'secret' => 'x', 'events' => ['ping']],
    ]);

    $delivery = WebhookDelivery::query()->create([
        'endpoint_id' => $endpoint->id,
        'event' => 'ping',
        'payload' => ['hi' => true],
        'signature' => 'sig',
        'status' => 'pending',
        'available_at' => now(),
    ]);

    (new DeliverWebhook($delivery->id))->handle();

    expect($delivery->fresh()->status)->toBe('delivered');
});
