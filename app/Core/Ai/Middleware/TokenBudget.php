<?php

namespace App\Core\Ai\Middleware;

use App\Core\Ai\BaseTenantAgent;
use App\Core\Ai\Exceptions\TokenBudgetExceededException;
use App\Core\Billing\UsageMeter;
use App\Core\Tenancy\TenantContext;
use App\Modules\Billing\Models\UsageEvent;
use Closure;
use Laravel\Ai\Prompts\AgentPrompt;

class TokenBudget
{
    public function handle(mixed $prompt, Closure $next): mixed
    {
        $tenantId = app(TenantContext::class)->id();
        if ($tenantId !== null) {
            $this->assertWithinBudget($tenantId);
        }

        $response = $next($prompt);
        $usage = $response->usage ?? null;
        if ($usage && $tenantId !== null) {
            $metadata = $prompt instanceof AgentPrompt ? [
                'agent' => $prompt->agent::class,
                'model' => $prompt->model,
            ] : [];

            $input = (int) ($usage->inputTokens ?? 0);
            $output = (int) ($usage->outputTokens ?? 0);

            app(UsageMeter::class)->record('ai.tokens.input', $input, $metadata);
            app(UsageMeter::class)->record('ai.tokens.output', $output, $metadata);

            if (
                $prompt instanceof AgentPrompt
                && $prompt->agent instanceof BaseTenantAgent
                && $prompt->agent->providerSource() === 'platform-fallback'
            ) {
                app(UsageMeter::class)->record('ai.tokens.platform-fallback', $input + $output, $metadata);
            }
        }

        return $response;
    }

    private function assertWithinBudget(string $tenantId): void
    {
        $limitConfig = config('vibesaas.ai_monthly_token_budget', 0);
        $limit = is_numeric($limitConfig) ? (int) $limitConfig : 0;
        if ($limit <= 0) {
            return;
        }

        $used = (float) UsageEvent::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $tenantId)
            ->whereIn('meter', ['ai.tokens.input', 'ai.tokens.output'])
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('quantity');

        if ($used >= $limit) {
            throw new TokenBudgetExceededException(
                "This tenant has reached the monthly AI token budget of {$limit}."
            );
        }
    }
}
