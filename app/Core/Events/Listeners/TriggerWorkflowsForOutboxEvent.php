<?php

namespace App\Core\Events\Listeners;

use App\Core\Events\DomainEventDispatched;
use App\Core\Workflows\WorkflowEngine;

class TriggerWorkflowsForOutboxEvent
{
    public function __construct(private readonly WorkflowEngine $engine) {}

    public function handle(DomainEventDispatched $event): void
    {
        $this->engine->trigger($event->type, ['payload' => $event->payload, 'tenant_id' => $event->tenantId], $event->tenantId);
    }
}
