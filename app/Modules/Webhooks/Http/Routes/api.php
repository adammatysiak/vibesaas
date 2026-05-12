<?php

use App\Modules\Webhooks\Models\WebhookDelivery;
use App\Modules\Webhooks\Models\WebhookEndpoint;
use App\Modules\Webhooks\Services\InboundWebhookRecorder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/webhooks')->group(function (): void {
    Route::get('/endpoints', fn () => WebhookEndpoint::query()->latest('id')->paginate(25))->name('api.webhooks.endpoints.index');
    Route::get('/deliveries', fn () => WebhookDelivery::query()->latest('id')->paginate(25))->name('api.webhooks.deliveries.index');

    Route::post('/inbound', function (Request $request, InboundWebhookRecorder $inbound) {
        $payload = $request->validate([
            'event' => ['required', 'string', 'max:150'],
            'payload' => ['required', 'array'],
            'source' => ['nullable', 'string', 'max:120'],
        ]);

        $event = $inbound->record(
            $payload['event'],
            $payload['payload'],
            $request->header('x-signature'),
            $payload['source'] ?? 'inbound',
        );

        return response()->json(['data' => $event], 201);
    })->name('api.webhooks.inbound.store');
});
