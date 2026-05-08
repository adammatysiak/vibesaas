<?php

namespace App\Core\Ai\Middleware;

use App\Core\Billing\UsageMeter;
use App\Core\Tenancy\TenantContext;
use Closure;

class TokenBudget
{
    public function handle($prompt, Closure $next)
    {
        $response = $next($prompt);
        $usage = $response->usage ?? null;
        if ($usage && app(TenantContext::class)->id()) {
            app(UsageMeter::class)->record('ai.tokens.input', (int) ($usage->inputTokens ?? 0));
            app(UsageMeter::class)->record('ai.tokens.output', (int) ($usage->outputTokens ?? 0));
        }

        return $response;
    }
}
