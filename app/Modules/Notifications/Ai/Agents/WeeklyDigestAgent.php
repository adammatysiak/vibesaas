<?php

namespace App\Modules\Notifications\Ai\Agents;

use App\Core\Ai\BaseTenantAgent;
use Laravel\Ai\Contracts\Agent;

class WeeklyDigestAgent extends BaseTenantAgent implements Agent
{
    public function instructions(): string
    {
        return 'Create a concise weekly tenant digest.';
    }
}
