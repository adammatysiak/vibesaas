<?php

namespace App\Core\Ai\Middleware;

use App\Core\Ai\BaseTenantAgent;
use App\Core\Ai\Exceptions\PendingApprovalException;
use App\Core\Tenancy\TenantContext;
use App\Modules\AiHub\Models\MutationApproval as MutationApprovalModel;
use Closure;
use Illuminate\Support\Facades\Auth;
use Laravel\Ai\Prompts\AgentPrompt;

class MutationApproval
{
    public function handle(mixed $prompt, Closure $next): mixed
    {
        if (! $prompt instanceof AgentPrompt) {
            return $next($prompt);
        }

        $agent = $prompt->agent;
        if (! ($agent instanceof BaseTenantAgent) || ! $agent->mutates()) {
            return $next($prompt);
        }

        $approvalId = $prompt->attachments['approval_id'] ?? null;
        if (is_int($approvalId) || is_string($approvalId)) {
            $row = MutationApprovalModel::query()->find($approvalId);
            if ($row instanceof MutationApprovalModel && $row->status === 'approved') {
                return $next($prompt);
            }
        }

        $row = MutationApprovalModel::query()->create([
            'tenant_id' => app(TenantContext::class)->id(),
            'user_id' => Auth::id(),
            'tool' => $agent::class,
            'arguments' => ['prompt' => $prompt->prompt, 'model' => $prompt->model],
            'status' => 'pending',
        ]);

        throw new PendingApprovalException($row->id);
    }
}
