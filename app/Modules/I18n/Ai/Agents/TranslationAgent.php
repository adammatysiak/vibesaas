<?php

namespace App\Modules\I18n\Ai\Agents;

use App\Core\Ai\BaseTenantAgent;
use Laravel\Ai\Contracts\Agent;

class TranslationAgent extends BaseTenantAgent implements Agent
{
    public function instructions(): string
    {
        return 'Translate missing application language keys. Return strict JSON key/value output only.';
    }
}
