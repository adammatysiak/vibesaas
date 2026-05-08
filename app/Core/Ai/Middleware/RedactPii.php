<?php

namespace App\Core\Ai\Middleware;

use Closure;

class RedactPii
{
    public function handle($prompt, Closure $next)
    {
        return $next($prompt);
    }
}
