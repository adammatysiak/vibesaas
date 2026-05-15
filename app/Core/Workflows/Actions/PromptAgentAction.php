<?php

namespace App\Core\Workflows\Actions;

use App\Core\Workflows\WorkflowAction;
use Illuminate\Support\Arr;
use Laravel\Ai\Contracts\Agent;

class PromptAgentAction implements WorkflowAction
{
    public function __construct(
        private readonly Agent $agent,
        private readonly string $prompt,
        private readonly bool $queued = true,
    ) {}

    /**
     * @param  array<string,mixed>  $context
     */
    public function handle(array $context = []): mixed
    {
        $prompt = strtr($this->prompt, $this->replacements($context));

        return $this->queued
            ? $this->agent->queue($prompt)
            : $this->agent->prompt($prompt);
    }

    /**
     * @param  array<string,mixed>  $context
     * @return array<string, string>
     */
    private function replacements(array $context): array
    {
        $replacements = ['{{ context_json }}' => $this->json($context)];

        foreach ($context as $key => $value) {
            $replacements["{{ {$key} }}"] = $this->stringify($value);
            $replacements["{{ {$key}_json }}"] = $this->json($value);
        }

        foreach (Arr::dot($context) as $key => $value) {
            $replacements["{{ {$key} }}"] = $this->stringify($value);
            $replacements["{{ {$key}_json }}"] = $this->json($value);
        }

        return $replacements;
    }

    private function stringify(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        return $this->json($value);
    }

    private function json(mixed $value): string
    {
        return (string) json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
