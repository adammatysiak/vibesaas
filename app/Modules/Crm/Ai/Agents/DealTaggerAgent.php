<?php

namespace App\Modules\Crm\Ai\Agents;

use App\Core\Ai\BaseTenantAgent;
use Laravel\Ai\Contracts\Agent;

class DealTaggerAgent extends BaseTenantAgent implements Agent
{
    public function instructions(): string
    {
        return 'Suggest deal tags from notes and descriptions.';
    }
}
