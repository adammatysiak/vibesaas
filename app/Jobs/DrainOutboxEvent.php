<?php

namespace App\Jobs;

use App\Modules\Webhooks\Models\OutboxEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DrainOutboxEvent implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $eventId) {}

    public function handle(): void
    {
        $event = OutboxEvent::query()->findOrFail($this->eventId);

        // Delivery routing is module-owned; the core job marks the event ready for adapters.
        $event->update([
            'status' => 'processed',
            'attempts' => $event->attempts + 1,
        ]);
    }
}
