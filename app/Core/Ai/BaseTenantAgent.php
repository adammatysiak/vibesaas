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

    /**
     * @var array{provider:string,model:string,source:string}|null
     */
    private ?array $resolvedProvider = null;

    /**
     * @return list<AuthorizeTool|TokenBudget|RedactPii|PromptCache|MutationApproval|AuditTool>
     */
    public function middleware(): array
    {
        return [new AuthorizeTool, new TokenBudget, new RedactPii, new PromptCache, new MutationApproval, new AuditTool];
    }

    /**
     * Gate ability required to invoke this agent. Null means open to any authenticated user.
     */
    public function permission(): ?string
    {
        return null;
    }

    /**
     * True when the agent's tools mutate tenant data. Mutating agents are routed through
     * the MutationApproval inbox and skip the prompt cache.
     */
    public function mutates(): bool
    {
        return false;
    }

    public function provider(): string
    {
        return $this->resolvedProvider()['provider'];
    }

    public function model(): string
    {
        return $this->resolvedProvider()['model'];
    }

    public function providerSource(): string
    {
        return $this->resolvedProvider()['source'];
    }

    /**
     * @return array{provider:string,model:string,source:string}
     */
    private function resolvedProvider(): array
    {
        return $this->resolvedProvider ??= app(TenantProviderResolver::class)->resolve();
    }
}
