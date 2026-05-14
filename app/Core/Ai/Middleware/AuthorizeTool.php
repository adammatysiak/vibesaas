<?php

namespace App\Core\Ai\Middleware;

use App\Core\Ai\BaseTenantAgent;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Laravel\Ai\Prompts\AgentPrompt;

class AuthorizeTool
{
    public function handle(mixed $prompt, Closure $next): mixed
    {
        if ($prompt instanceof AgentPrompt) {
            $agent = $prompt->agent;
            $permission = $agent instanceof BaseTenantAgent ? $agent->permission() : null;

            if ($permission !== null) {
                $user = Auth::user();
                if ($user === null || ! Gate::forUser($user)->allows($permission)) {
                    throw new AuthorizationException("Not authorized to run agent: {$permission}");
                }
            }
        }

        return $next($prompt);
    }
}
