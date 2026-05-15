<?php

namespace App\Modules\Automations\Http\Controllers;

use App\Models\User;
use App\Modules\AiHub\Models\AiAgentRun;
use App\Modules\AiHub\Models\MutationApproval;
use App\Modules\Automations\Models\AutomationWorkflow;
use App\Modules\Automations\Services\AutomationRunner;
use App\Modules\Automations\Support\ReadyAutomations;
use App\Modules\Billing\Models\UsageEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AutomationController
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        abort_if($user === null, 401);
        abort_unless($user->can('automations.view') || $user->can('automations.manage'), 403);

        $tenantId = $user->tenant_id;

        return Inertia::render('Automations/Index', [
            'workflows' => $this->workflowsPayload($tenantId),
            'recent_runs' => $this->runHistoryPayload($tenantId),
            'pending_approvals' => $this->approvalPayload($user, $tenantId),
            'token_budget' => $this->tokenBudgetPayload($tenantId),
            'ready_automations' => collect(ReadyAutomations::all())->map(fn (array $item): array => [
                'name' => $item['name'],
                'trigger' => $item['trigger'],
                'description' => $item['description'],
            ])->all(),
        ]);
    }

    public function apiIndex(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);
        abort_unless($user->can('automations.view') || $user->can('automations.manage'), 403);

        return response()->json([
            'data' => $this->workflowsPayload($user->tenant_id),
        ]);
    }

    public function runs(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);
        abort_unless($user->can('automations.view') || $user->can('automations.manage'), 403);

        return response()->json([
            'data' => $this->runHistoryPayload($user->tenant_id, (int) $request->integer('limit', 30)),
        ]);
    }

    public function dashboard(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);
        abort_unless($user->can('automations.view') || $user->can('automations.manage'), 403);

        return response()->json([
            'token_budget' => $this->tokenBudgetPayload($user->tenant_id),
            'pending_approvals' => $this->approvalPayload($user, $user->tenant_id),
            'recent_runs' => $this->runHistoryPayload($user->tenant_id, 15),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);
        abort_unless($user->can('automations.manage'), 403);

        $payload = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'trigger' => ['required', 'string', 'max:120'],
            'enabled' => ['nullable', 'boolean'],
            'definition' => ['nullable', 'array'],
            'definition.agent' => ['nullable', 'string', 'max:255'],
            'definition.prompt' => ['nullable', 'string'],
            'definition.queued' => ['nullable', 'boolean'],
            'definition.conditions' => ['nullable', 'array'],
            'definition.actions' => ['nullable', 'array'],
            'definition.schedule' => ['nullable', 'array'],
        ]);

        $workflow = AutomationWorkflow::query()->create([
            'tenant_id' => $user->tenant_id,
            'name' => $payload['name'],
            'trigger' => $payload['trigger'],
            'enabled' => (bool) ($payload['enabled'] ?? true),
            'definition' => (array) ($payload['definition'] ?? []),
        ]);

        return response()->json(['data' => $this->transformWorkflow($workflow)], 201);
    }

    public function update(Request $request, AutomationWorkflow $workflow): JsonResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);
        abort_unless($user->can('automations.manage'), 403);
        $this->authorizeWorkflowTenant($user, $workflow);

        $payload = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'trigger' => ['sometimes', 'string', 'max:120'],
            'enabled' => ['sometimes', 'boolean'],
            'definition' => ['sometimes', 'array'],
            'definition.agent' => ['nullable', 'string', 'max:255'],
            'definition.prompt' => ['nullable', 'string'],
            'definition.queued' => ['nullable', 'boolean'],
            'definition.conditions' => ['nullable', 'array'],
            'definition.actions' => ['nullable', 'array'],
            'definition.schedule' => ['nullable', 'array'],
        ]);

        $workflow->fill($payload)->save();
        $freshWorkflow = $workflow->fresh() ?? $workflow;

        return response()->json(['data' => $this->transformWorkflow($freshWorkflow)]);
    }

    public function run(Request $request, AutomationWorkflow $workflow, AutomationRunner $runner): JsonResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);
        abort_unless($user->can('automations.manage'), 403);
        $this->authorizeWorkflowTenant($user, $workflow);

        $payload = $request->validate([
            'context' => ['nullable', 'array'],
        ]);

        $report = $runner->run($workflow, array_merge(
            ['requested_by' => $user->id],
            (array) ($payload['context'] ?? []),
        ));
        $freshWorkflow = $workflow->fresh() ?? $workflow;

        return response()->json([
            'data' => [
                'workflow' => $this->transformWorkflow($freshWorkflow),
                'report' => $report,
            ],
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function workflowsPayload(?string $tenantId): array
    {
        return AutomationWorkflow::query()
            ->withoutGlobalScopes()
            ->when($tenantId, fn ($query) => $query->where('tenant_id', $tenantId))
            ->withCount('runs')
            ->latest()
            ->get()
            ->map(fn (AutomationWorkflow $workflow): array => $this->transformWorkflow($workflow))
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function runHistoryPayload(?string $tenantId, int $limit = 30): array
    {
        return AiAgentRun::query()
            ->withoutGlobalScopes()
            ->when($tenantId, fn ($query) => $query->where('tenant_id', $tenantId))
            ->whereNotNull('automation_workflow_id')
            ->latest()
            ->limit(max(1, min(100, $limit)))
            ->get()
            ->map(fn ($run): array => [
                'id' => $run->getKey(),
                'automation_workflow_id' => $run->getAttribute('automation_workflow_id'),
                'agent' => $run->getAttribute('agent'),
                'status' => $run->getAttribute('status'),
                'input' => $run->getAttribute('input'),
                'output' => $run->getAttribute('output'),
                'created_at' => $run->created_at?->toISOString(),
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function approvalPayload(User $user, ?string $tenantId): array
    {
        if (! ($user->can('aihub.view') || $user->can('aihub.manage'))) {
            return [];
        }

        return MutationApproval::query()
            ->withoutGlobalScopes()
            ->where('status', 'pending')
            ->when($tenantId, fn ($query) => $query->where('tenant_id', $tenantId))
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn (MutationApproval $approval): array => [
                'id' => $approval->id,
                'tool' => $approval->tool,
                'status' => $approval->status,
                'created_at' => $approval->created_at?->toISOString(),
            ])
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function tokenBudgetPayload(?string $tenantId): array
    {
        $configuredLimit = config('vibesaas.ai_monthly_token_budget', 0);
        $limit = is_numeric($configuredLimit) ? (int) $configuredLimit : 0;
        $windowStart = now()->startOfMonth();

        $usageByMeter = UsageEvent::query()
            ->withoutGlobalScopes()
            ->when($tenantId, fn ($query) => $query->where('tenant_id', $tenantId))
            ->whereBetween('created_at', [$windowStart, now()])
            ->whereIn('meter', ['ai.tokens.input', 'ai.tokens.output', 'ai.tokens.platform-fallback'])
            ->get(['meter', 'quantity'])
            ->groupBy('meter')
            ->map(function ($events): float {
                $sum = $events->sum('quantity');

                return is_numeric($sum) ? (float) $sum : 0.0;
            })
            ->all();

        $total = array_sum($usageByMeter);

        return [
            'window_start' => $windowStart->toDateString(),
            'limit' => $limit > 0 ? $limit : null,
            'used' => $total,
            'remaining' => $limit > 0 ? max(0, $limit - $total) : null,
            'percentage' => $limit > 0 ? round(min(100, ($total / max(1, $limit)) * 100), 2) : null,
            'meters' => $usageByMeter,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function transformWorkflow(AutomationWorkflow $workflow): array
    {
        $lastRanAt = $workflow->getAttribute('last_ran_at');

        return [
            'id' => $workflow->id,
            'tenant_id' => $workflow->tenant_id,
            'name' => $workflow->name,
            'trigger' => $workflow->trigger,
            'enabled' => (bool) $workflow->enabled,
            'last_ran_at' => $lastRanAt instanceof \DateTimeInterface ? $lastRanAt->format(DATE_ATOM) : null,
            'definition' => $workflow->normalizedDefinition(),
            'runs_count' => $workflow->runs_count ?? $workflow->runs()->count(),
            'created_at' => $workflow->created_at?->toISOString(),
        ];
    }

    private function authorizeWorkflowTenant(User $user, AutomationWorkflow $workflow): void
    {
        if ($workflow->tenant_id !== null && $user->tenant_id !== $workflow->tenant_id) {
            abort(404);
        }
    }
}
