<?php

namespace App\Core\Ai\Middleware;

use App\Core\Ai\BaseTenantAgent;
use App\Core\Tenancy\TenantContext;
use Closure;
use Illuminate\Support\Facades\Cache;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\StreamableAgentResponse;
use Laravel\Ai\Responses\TextResponse;

class PromptCache
{
    public function handle($prompt, Closure $next)
    {
        if (! $prompt instanceof AgentPrompt) {
            return $next($prompt);
        }

        $agent = $prompt->agent;
        if ($agent instanceof BaseTenantAgent && $agent->mutates()) {
            return $next($prompt);
        }

        $tenantId = app(TenantContext::class)->id() ?? 'platform';
        $hash = hash('sha256', $prompt->prompt.'|'.$prompt->attachments->toJson());
        $key = "ai:cache:{$tenantId}:".$agent::class.":{$prompt->model}:{$hash}";
        $ttl = (int) config('vibesaas.ai_cache_ttl', 86400);

        if ($cached = Cache::get($key)) {
            return $cached;
        }

        $response = $next($prompt);

        if ($response instanceof TextResponse && ! $response instanceof StreamableAgentResponse) {
            Cache::put($key, $response, $ttl);
        }

        return $response;
    }
}
