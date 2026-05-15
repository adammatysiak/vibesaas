<?php

namespace App\Modules\Automations\Services;

use App\Core\Workflows\WorkflowEngine;
use App\Modules\AiHub\Models\AiAgentRun;
use App\Modules\Automations\Models\AutomationWorkflow;
use Illuminate\Contracts\Support\Arrayable;

class AutomationRunner
{
    public function __construct(private readonly WorkflowEngine $engine) {}

    /**
     * @param  array<string,mixed>  $context
     * @return array{skipped:bool,reason?:string,results?:array<int,array{ok:bool,result:mixed}|array{ok:bool,error:string}>}
     */
    public function run(AutomationWorkflow $workflow, array $context = []): array
    {
        $run = AiAgentRun::query()->create([
            'tenant_id' => $workflow->tenant_id,
            'automation_workflow_id' => $workflow->id,
            'agent' => $this->agentClass($workflow),
            'status' => 'running',
            'input' => $this->normalizeValue($context),
        ]);

        try {
            $report = $this->engine->runWorkflow($workflow, $context);

            $run->forceFill([
                'status' => $report['skipped'] ? 'skipped' : 'completed',
                'output' => $this->normalizeValue($report),
            ])->save();

            return $report;
        } catch (\Throwable $e) {
            $run->forceFill([
                'status' => 'failed',
                'output' => [
                    'error' => $e->getMessage(),
                    'exception' => $e::class,
                ],
            ])->save();

            throw $e;
        }
    }

    private function agentClass(AutomationWorkflow $workflow): string
    {
        $definition = $workflow->normalizedDefinition();

        $firstActionAgent = collect((array) ($definition['actions'] ?? []))
            ->first(fn ($action): bool => is_array($action) && ($action['type'] ?? null) === 'agent' && is_string($action['agent'] ?? null));

        if (is_array($firstActionAgent) && is_string($firstActionAgent['agent'] ?? null)) {
            return $firstActionAgent['agent'];
        }

        $agent = $definition['agent'] ?? null;

        return is_string($agent) && $agent !== '' ? $agent : 'workflow';
    }

    private function normalizeValue(mixed $value): mixed
    {
        if (is_null($value) || is_scalar($value)) {
            return $value;
        }

        if (is_array($value)) {
            return array_map(fn (mixed $item) => $this->normalizeValue($item), $value);
        }

        if ($value instanceof Arrayable) {
            return $this->normalizeValue($value->toArray());
        }

        if ($value instanceof \JsonSerializable) {
            return $this->normalizeValue($value->jsonSerialize());
        }

        if ($value instanceof \UnitEnum) {
            return $value instanceof \BackedEnum ? $value->value : $value->name;
        }

        if ($value instanceof \Stringable) {
            return (string) $value;
        }

        if (is_object($value)) {
            return ['object' => $value::class];
        }

        return ['value' => get_debug_type($value)];
    }
}
