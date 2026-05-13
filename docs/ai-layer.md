# AI Layer

Runtime AI is built on the official `laravel/ai` SDK. vibesaas adds SaaS-specific tenancy, authorization, budgeting, and audit behavior.

## Core components

- `BaseTenantAgent`:
  - Implements default middleware chain.
  - Uses `Promptable` and `RemembersConversations`.
- `TenantProviderResolver`:
  - Resolves tenant BYOK provider credentials.
  - Falls back to configured local/platform provider.
- `ModuleAgentRegistry`:
  - Discovers module agents/tools for AiHub registry views.
- `TenantConversationStore`:
  - Ensures `tenant_id` stamping on conversation rows.

## Middleware chain

- `AuthorizeTool`: policy + permission check before tool execution.
- `TokenBudget`: enforces monthly tenant token limits.
- `RedactPii`: strips sensitive data before prompt dispatch.
- `PromptCache`: tenant-aware Redis prompt caching for deterministic prompts.
- `MutationApproval`: stages mutating tool calls behind approvals.
- `AuditTool`: writes prompt/tool activity logs.

## Usage metering

- AI usage is recorded through `App\Core\Billing\UsageMeter`.
- Standard meters include:
  - `ai.tokens.input`
  - `ai.tokens.output`
  - `ai.tokens.platform-fallback`

## Testing policy

- AI tests rely on SDK fakes (`Ai::fake(...)` or agent fakes).
- CI never requires live provider calls.
