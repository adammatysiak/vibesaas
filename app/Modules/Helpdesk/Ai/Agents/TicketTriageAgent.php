<?php

namespace App\Modules\Helpdesk\Ai\Agents;

use App\Core\Ai\BaseTenantAgent;
use Laravel\Ai\Contracts\Agent;

class TicketTriageAgent extends BaseTenantAgent implements Agent
{
    public function instructions(): string
    {
        return 'Categorize and prioritize new support tickets.';
    }
}
