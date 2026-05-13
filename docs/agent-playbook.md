# Agent Playbook

This playbook is the implementation contract for AI coding agents and contributors writing AI-enabled features.

## Mandatory Read Order

1. `.ai/pre-prompt.md`
2. `AGENTS.md`
3. Owning module spec: `app/Modules/<Name>/docs/spec.md`
4. Related docs in `docs/` for the capability you are changing

## Non-Negotiable Rules

- Keep changes in the owning module under `app/Modules/<Name>/`.
- Only move code to `app/Core/` for true cross-module primitives.
- Use generators before hand-written scaffolding.
- Runtime AI must use official `laravel/ai` contracts/helpers only.
- Never write direct provider HTTP clients.
- Keep tenant safety explicit (`tenant_id`, authorization, RLS notes).
- Route usage billing through `App\Core\Billing\UsageMeter`.
- Update specs/tests and fake AI calls with `Ai::fake(...)`.

## Generator-First Commands

```bash
php artisan make:module <Name>
php artisan make:module-agent <Module>/<AgentName>
php artisan make:module-tool <Module>/<ToolName>
php artisan make:workflow <Module> <workflow-name>
php artisan make:filament-resource <ResourceName> --module=<Module>
```

## Agent Implementation Standard

Use SDK contracts and traits directly:

```php
<?php

namespace App\Modules\Helpdesk\Ai\Agents;

use Laravel\Ai\Agent\Concerns\Promptable;
use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Agent;

final class TicketTriageAgent implements Agent
{
    use Promptable;
    use RemembersConversations;

    public function instructions(): string
    {
        return 'Classify ticket priority and category for support routing.';
    }
}
```

## Tool Implementation Standard

```php
<?php

namespace App\Modules\Helpdesk\Ai\Tools;

use Laravel\Ai\Contracts\Tool;

final class FindOpenTickets implements Tool
{
    public function name(): string
    {
        return 'find_open_tickets';
    }

    public function description(): string
    {
        return 'Returns open tenant tickets using policy-safe filters.';
    }

    public function parameters(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'limit' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 50],
            ],
        ];
    }

    public function __invoke(array $arguments): array
    {
        return ['status' => 'ok'];
    }
}
```

## Tenant Safety Protocol

Before shipping, confirm all are true:

- Affected tables include tenant scoping.
- Authorization is enforced for read/write surfaces.
- RLS policy notes are captured for relevant migrations/tables.
- Any background or automation path resolves tenant context explicitly.

## Mutation and Approval Protocol

- Mutating tool operations must run through mutation approvals.
- Unapproved tool runs cannot perform persistent writes.
- Approval/rejection routes and audit visibility must remain tenant-safe.

## Billing and Metering Protocol

- Any token/API metered behavior records usage through `UsageMeter`.
- Do not bypass meter sinks with direct vendor billing calls.

## Testing Protocol

- Unit/feature tests cover behavior changes.
- AI tests use `Ai::fake(...)`.
- CI runs without live model/provider calls.

Example:

```php
use Laravel\Ai\Facades\Ai;

Ai::fake([
    'helpdesk.ticket-triage' => 'high-priority billing issue',
]);
```

## PR Checklist

- Owning module and spec were reviewed first.
- Generator-first approach used where scaffolding is needed.
- Tenant safety and policy coverage are explicit.
- AI SDK contracts are respected.
- Usage metering path is correct.
- Specs, tests, and docs are updated.
