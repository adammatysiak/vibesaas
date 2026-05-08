<?php

namespace App\Core\Ai;

use App\Core\Ai\Middleware\AuditTool;
use App\Core\Ai\Middleware\AuthorizeTool;
use App\Core\Ai\Middleware\MutationApproval;
use App\Core\Ai\Middleware\PromptCache;
use App\Core\Ai\Middleware\RedactPii;
use App\Core\Ai\Middleware\TokenBudget;
use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasMiddleware;
use Laravel\Ai\Promptable;

abstract class BaseTenantAgent implements Conversational, HasMiddleware
{
    use Promptable, RemembersConversations;

    public function middleware(): array
    {
        return [new AuthorizeTool, new TokenBudget, new RedactPii, new PromptCache, new MutationApproval, new AuditTool];
    }
}
