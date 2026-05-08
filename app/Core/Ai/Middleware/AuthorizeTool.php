<?php

namespace App\Core\Ai\Middleware;

use Closure;

class AuthorizeTool
{
    public function handle($prompt, Closure $next)
    {
        return $next($prompt);
    }
}
