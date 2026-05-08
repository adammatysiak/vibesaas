<?php

namespace App\Modules\Oms\Ai\Agents;

use App\Core\Ai\BaseTenantAgent;
use Laravel\Ai\Contracts\Agent;

class OrderAnomalyAgent extends BaseTenantAgent implements Agent
{
    public function instructions(): string
    {
        return 'Flag suspicious or anomalous orders.';
    }
}
