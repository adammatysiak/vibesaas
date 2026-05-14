<?php

namespace App\Jobs;

use App\Core\Events\OutboxDispatcher;
use App\Core\Tenancy\TenantAwareJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DrainOutboxEvent implements ShouldQueue
{
    use Queueable, TenantAwareJob;

    public int $tries = 5;

    /** @var list<int> */
    public array $backoff = [30, 120, 600, 1800];

    public function __construct(public int $eventId)
    {
        $this->captureTenant();
    }

    public function handle(OutboxDispatcher $dispatcher): void
    {
        $dispatcher->dispatchById($this->eventId);
    }
}
