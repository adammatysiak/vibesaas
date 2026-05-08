<?php

namespace App\Core\Workflows\Actions;

use App\Core\Workflows\WorkflowAction;
use Laravel\Ai\Contracts\Agent;

class PromptAgentAction implements WorkflowAction
{
    public function __construct(
        private readonly Agent $agent,
        private readonly string $prompt,
        private readonly bool $queued = true,
    ) {}

    public function handle(array $context = []): mixed
    {
        $prompt = strtr($this->prompt, collect($context)->mapWithKeys(fn ($value, $key) => ["{{ {$key} }}" => (string) $value])->all());

        return $this->queued
            ? $this->agent->queue($prompt)
            : $this->agent->prompt($prompt);
    }
}
