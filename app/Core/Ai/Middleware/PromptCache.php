<?php

namespace App\Core\Ai\Middleware;

use App\Core\Tenancy\TenantContext;
use Closure;
use Illuminate\Support\Facades\Cache;

class PromptCache
{
    public function handle($prompt, Closure $next)
    {
        if (! is_string($prompt->prompt ?? null)) {
            return $next($prompt);
        }

        $key = 'ai:cache:'.sha1(app(TenantContext::class)->id().'|'.get_debug_type($prompt).'|'.$prompt->prompt);

        return Cache::remember($key, (int) config('vibesaas.ai_cache_ttl', 86400), fn () => $next($prompt));
    }
}
