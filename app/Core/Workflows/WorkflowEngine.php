<?php

namespace App\Core\Workflows;

use App\Modules\Automations\Models\AutomationWorkflow;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

/**
 * Trigger/condition/action engine.
 *
 *  - run() executes a literal action sequence (used ad-hoc + by tests).
 *  - trigger() loads every enabled workflow bound to a trigger event, evaluates
 *    conditions, and runs the matching ones — this is what the outbox listener calls
 *    when a domain event lands.
 */
class WorkflowEngine
{
    public function __construct(
        private readonly ActionRegistry $actions,
        private readonly ConditionEvaluator $conditions,
    ) {}

    /**
     * @param  iterable<int|string, WorkflowAction>  $actions
     * @param  array<string,mixed>  $context
     * @return Collection<int|string, array{ok:bool,result:mixed}|array{ok:bool,error:string}>
     */
    public function run(iterable $actions, array $context = []): Collection
    {
        return collect($actions)->map(function (WorkflowAction $action) use ($context) {
            try {
                return ['ok' => true, 'result' => $this->normalizeValue($action->handle($context))];
            } catch (\Throwable $e) {
                return ['ok' => false, 'error' => $e->getMessage()];
            }
        });
    }

    /**
     * @param  array<string,mixed>  $context
     * @return array{skipped:bool,reason?:string,results?:array<int,array{ok:bool,result:mixed}|array{ok:bool,error:string}>}
     */
    public function runWorkflow(AutomationWorkflow $workflow, array $context = []): array
    {
        $definition = $workflow->normalizedDefinition();
        $conditions = array_values(array_map(
            fn (array $condition): array => array_values($condition),
            array_filter((array) ($definition['conditions'] ?? []), is_array(...))
        ));
        $actions = (array) ($definition['actions'] ?? []);

        if (! $this->conditions->matches($conditions, $context)) {
            return ['skipped' => true, 'reason' => 'conditions'];
        }

        if ($actions === []) {
            return ['skipped' => true, 'reason' => 'no_actions'];
        }

        $instances = [];
        foreach ($actions as $action) {
            $normalizedAction = $this->normalizeActionDefinition($action);
            if ($normalizedAction === null) {
                continue;
            }

            $instances[] = $this->actions->make($normalizedAction);
        }

        $results = $this->run($instances, $context);

        $workflow->forceFill(['last_ran_at' => now()])->save();

        return ['skipped' => false, 'results' => $results->values()->all()];
    }

    /**
     * @param  array<string,mixed>  $context
     * @return Collection<int, array{skipped:bool,reason?:string,results?:array<int,array{ok:bool,result:mixed}|array{ok:bool,error:string}>}>
     */
    public function trigger(string $event, array $context = [], ?string $tenantId = null): Collection
    {
        $workflows = AutomationWorkflow::query()
            ->withoutGlobalScopes()
            ->where('enabled', true)
            ->where('trigger', $event)
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->get();

        return $workflows->mapWithKeys(fn (AutomationWorkflow $workflow) => [$workflow->id => $this->runWorkflow($workflow, $context)]);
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

    /**
     * @return array<string,mixed>|null
     */
    private function normalizeActionDefinition(mixed $action): ?array
    {
        if (! is_array($action)) {
            return null;
        }

        $normalized = [];
        foreach ($action as $key => $value) {
            if (! is_string($key)) {
                continue;
            }

            $normalized[$key] = $value;
        }

        return $normalized;
    }
}
