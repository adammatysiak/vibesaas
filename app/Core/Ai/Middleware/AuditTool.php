<?php

namespace App\Core\Ai\Middleware;

use App\Core\Audit\ActivityLogger;
use Closure;

class AuditTool
{
    public function handle($prompt, Closure $next)
    {
        app(ActivityLogger::class)->log('ai.prompt.started', ['agent_prompt' => method_exists($prompt, 'toArray') ? $prompt->toArray() : get_debug_type($prompt)]);
        $response = $next($prompt);
        app(ActivityLogger::class)->log('ai.prompt.completed', ['response' => get_debug_type($response)]);

        return $response;
    }
}
