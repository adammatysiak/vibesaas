<?php

use App\Core\Workflows\ActionRegistry;
use App\Core\Workflows\WorkflowAction;
use App\Core\Workflows\WorkflowEngine;
use App\Modules\Automations\Models\AutomationWorkflow;

it('runs literal action sequences and captures per-action failures', function () {
    $ok = new class implements WorkflowAction
    {
        public function handle(array $context = []): mixed
        {
            return 'fine';
        }
    };
    $boom = new class implements WorkflowAction
    {
        public function handle(array $context = []): mixed
        {
            throw new RuntimeException('nope');
        }
    };

    $results = app(WorkflowEngine::class)->run([$ok, $boom])->all();

    expect($results[0])->toMatchArray(['ok' => true, 'result' => 'fine'])
        ->and($results[1])->toMatchArray(['ok' => false, 'error' => 'nope']);
});

it('triggers matching workflows and skips when conditions reject the context', function () {
    app(ActionRegistry::class)->register('flag', fn (array $action) => new class($action) implements WorkflowAction
    {
        public function __construct(public array $action) {}

        public function handle(array $context = []): mixed
        {
            return ['fired' => $this->action['name'] ?? null];
        }
    });

    $matching = AutomationWorkflow::query()->create([
        'name' => 'High priority',
        'trigger' => 'ticket.created',
        'enabled' => true,
        'definition' => [
            'conditions' => [['payload.priority', '=', 'high']],
            'actions' => [['type' => 'flag', 'name' => 'fired-matching']],
        ],
    ]);

    $skipping = AutomationWorkflow::query()->create([
        'name' => 'VIP only',
        'trigger' => 'ticket.created',
        'enabled' => true,
        'definition' => [
            'conditions' => [['payload.vip', '=', true]],
            'actions' => [['type' => 'flag', 'name' => 'fired-vip']],
        ],
    ]);

    $report = app(WorkflowEngine::class)->trigger('ticket.created', ['payload' => ['priority' => 'high', 'vip' => false]])->all();

    expect($report[$matching->id]['skipped'])->toBeFalse()
        ->and($report[$matching->id]['results'][0]['result'])->toBe(['fired' => 'fired-matching'])
        ->and($report[$skipping->id]['skipped'])->toBeTrue();

    expect($matching->fresh()->last_ran_at)->not->toBeNull()
        ->and($skipping->fresh()->last_ran_at)->toBeNull();
});
