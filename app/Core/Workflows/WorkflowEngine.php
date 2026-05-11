<?php

namespace App\Core\Workflows;

use App\Modules\Automations\Models\AutomationWorkflow;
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

    public function run(iterable $actions, array $context = []): Collection
    {
        return collect($actions)->map(function (WorkflowAction $action) use ($context) {
            try {
                return ['ok' => true, 'result' => $action->handle($context)];
            } catch (\Throwable $e) {
                return ['ok' => false, 'error' => $e->getMessage()];
            }
        });
    }

    public function trigger(string $event, array $context = [], ?string $tenantId = null): Collection
    {
        $workflows = AutomationWorkflow::query()
            ->withoutGlobalScopes()
            ->where('enabled', true)
            ->where('trigger', $event)
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->get();

        return $workflows->mapWithKeys(function (AutomationWorkflow $workflow) use ($context) {
            $definition = (array) $workflow->definition;
            $conditions = (array) ($definition['conditions'] ?? []);
            $actions = (array) ($definition['actions'] ?? []);

            if (! $this->conditions->matches($conditions, $context)) {
                return [$workflow->id => ['skipped' => true, 'reason' => 'conditions']];
            }

            $instances = array_map(fn (array $action) => $this->actions->make($action), $actions);
            $results = $this->run($instances, $context);
            $workflow->forceFill(['last_ran_at' => now()])->save();

            return [$workflow->id => ['skipped' => false, 'results' => $results->all()]];
        });
    }
}
