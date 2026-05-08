<?php

namespace App\Modules\Helpdesk\Ai\Agents;

use App\Core\Ai\BaseTenantAgent;
use Laravel\Ai\Contracts\Agent;

class ReplyDrafterAgent extends BaseTenantAgent implements Agent
{
    public function instructions(): string
    {
        return 'Draft support replies for human approval.';
    }
}
