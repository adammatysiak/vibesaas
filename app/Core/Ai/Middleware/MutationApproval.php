<?php

namespace App\Core\Ai\Middleware;

use Closure;

class MutationApproval
{
    public function handle($prompt, Closure $next)
    {
        // Mutating tools mark themselves in metadata; this placeholder keeps the chokepoint central.
        return $next($prompt);
    }
}
