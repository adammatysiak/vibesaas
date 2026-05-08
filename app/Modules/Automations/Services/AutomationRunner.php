<?php

namespace App\Modules\Automations\Services;

use App\Core\Workflows\WorkflowEngine;
use App\Modules\AiHub\Models\AiAgentRun;
use App\Modules\Automations\Models\AutomationWorkflow;

class AutomationRunner
{
    public function __construct(private readonly WorkflowEngine $engine) {}

    public function run(AutomationWorkflow $workflow, array $context = []): void
    {
        AiAgentRun::query()->create([
            'tenant_id' => $workflow->tenant_id,
            'agent' => data_get($workflow->definition, 'agent', 'workflow'),
            'status' => 'started',
            'input' => $context,
        ]);

        $this->engine->run([], $context);

        $workflow->update(['last_ran_at' => now()]);
    }
}
