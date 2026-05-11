<?php

use App\Core\Events\DomainEventDispatched;
use App\Core\Events\Outbox;
use App\Core\Events\OutboxDispatcher;
use App\Modules\Webhooks\Models\OutboxEvent;
use Illuminate\Support\Facades\Event;

it('drains pending outbox events onto the laravel event bus', function () {
    Event::fake([DomainEventDispatched::class]);

    app(Outbox::class)->record('user.signed_up', ['user_id' => 42]);

    $processed = app(OutboxDispatcher::class)->drain();

    expect($processed)->toBe(1)
        ->and(OutboxEvent::query()->first()->status)->toBe('dispatched');

    Event::assertDispatched(DomainEventDispatched::class, fn ($e) => $e->type === 'user.signed_up' && $e->payload === ['user_id' => 42]);
});

it('skips rows that are not yet available', function () {
    OutboxEvent::query()->create([
        'type' => 'deferred.event',
        'payload' => ['x' => 1],
        'status' => 'pending',
        'available_at' => now()->addHour(),
    ]);

    expect(app(OutboxDispatcher::class)->drain())->toBe(0);
});
