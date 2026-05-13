# Developer Handbook

This handbook is the single entrypoint for engineers building on `vibesaas`.

## Quick Links

- Fast setup: `docs/install-2min.md`
- Architecture: `docs/architecture.md`
- Module map: `docs/modules.md`
- AI runtime model: `docs/ai-layer.md`
- Tenancy model: `docs/tenancy.md`
- Billing meters: `docs/billing-meters.md`
- RBAC: `docs/rbac.md`
- GDPR: `docs/gdpr.md`
- Deployment: `docs/deployment.md`
- Agent coding contract: `AGENTS.md`

## 2-Minute Local Start

Use the one-command scripts:

macOS / Linux:

```bash
bash scripts/install-2min.sh
```

Windows:

```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\install-2min.ps1
```

Then run:

```bash
php artisan serve
npm run dev
```

Demo credentials:

- email: `admin@example.com`
- password: `admin1234`
- tenant: `http://acme.localhost`

## Platform Features

Core platform capabilities:

- Single-database multi-tenancy with `tenant_id` scoping, tenant resolution, and PostgreSQL RLS notes.
- Modular monolith architecture with module discovery and module-local ownership.
- Admin panel with Filament resources per module.
- Tenant/customer portal with Inertia + React.
- AI runtime with official `laravel/ai` SDK only.
- AI guardrails: authorization, token budgets, redaction, prompt cache, mutation approvals, audit.
- Usage metering routed through `App\Core\Billing\UsageMeter`.
- Stripe subscription + usage billing flows.
- Automations and workflow execution hooks.
- Webhook outbox and delivery pipeline.
- Audit/compliance helpers for export/forget flows.

Business and platform modules shipped in-tree:

- `Auth`, `Directory`, `Billing`, `Rbac`, `Encryption`, `I18n`, `Compliance`, `CustomFields`, `Search`, `AiHub`, `Automations`, `Webhooks`
- `Crm`, `Catalog`, `Oms`, `Inventory`, `Shipping`, `Helpdesk`, `Notifications`

## Daily Development Workflow

1. Read `.ai/pre-prompt.md`.
2. Identify owning module and read `app/Modules/<Name>/docs/spec.md`.
3. Use generators first:
   - `php artisan make:module <Name>`
   - `php artisan make:module-agent <Module>/<AgentName>`
   - `php artisan make:module-tool <Module>/<ToolName>`
   - `php artisan make:workflow <Module> <workflow-name>`
   - `php artisan make:filament-resource <ResourceName> --module=<Module>`
4. Keep changes in the owning module unless truly shared (`app/Core/`).
5. Add or update tests.
6. Update docs/spec/changelog when behavior changes.

## Runtime AI Rules

- Agents must implement `Laravel\Ai\Contracts\Agent`.
- Agents should use `Promptable`; conversational agents use `RemembersConversations`.
- Tools must implement `Laravel\Ai\Contracts\Tool`.
- Never build direct provider HTTP clients.
- Tenant-safe AI behavior and billing metering are mandatory.

## Tenant Safety Checklist

- Tenant-scoped models include `tenant_id`.
- Authorization policy coverage exists for mutating operations.
- RLS notes are documented for affected Postgres tables.
- Tooling and jobs execute in tenant context.
- Any usage-costing behavior records through `UsageMeter`.

## Test and Quality Commands

```bash
php artisan test
php vendor/bin/pint --test
php vendor/bin/phpstan analyse --memory-limit=1G
npm run typecheck
npm run build
```

For AI tests:

- Use `Ai::fake(...)`.
- Do not call real providers in CI.

## Full Infrastructure Mode

When you need production-like local services:

```bash
docker compose up -d postgres redis meilisearch mailpit ollama
```

Use this for Redis-backed behaviors, vector/search flows, mail capture, and local LLM development.

## Delivery Checklist

- Module ownership respected.
- Tenant and policy safety explicit.
- AI SDK contracts respected.
- Usage metering path correct.
- Tests and docs updated.
