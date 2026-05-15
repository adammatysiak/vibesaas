<?php

namespace App\Core\Events\Listeners;

use App\Core\Events\DomainEventDispatched;
use App\Core\Webhooks\WebhookDispatcher;

class DispatchWebhooksForOutboxEvent
{
    public function __construct(private readonly WebhookDispatcher $dispatcher) {}

    public function handle(DomainEventDispatched $event): void
    {
        $this->dispatcher->dispatch($event->type, (array) $event->payload, $event->tenantId);
    }
}
