<?php

namespace App\Jobs;

use App\Core\Events\OutboxDispatcher;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DrainOutboxEvent implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    public array $backoff = [30, 120, 600, 1800];

    public function __construct(public int $eventId) {}

    public function handle(OutboxDispatcher $dispatcher): void
    {
        $dispatcher->dispatchById($this->eventId);
    }
}
