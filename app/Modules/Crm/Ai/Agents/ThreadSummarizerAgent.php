<?php

namespace App\Modules\Crm\Ai\Agents;

use App\Core\Ai\BaseTenantAgent;
use Laravel\Ai\Contracts\Agent;

class ThreadSummarizerAgent extends BaseTenantAgent implements Agent
{
    public function instructions(): string
    {
        return 'Summarize CRM activity threads.';
    }
}
