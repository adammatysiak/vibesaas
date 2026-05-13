# Architecture

vibesaas is a Laravel 13 modular monolith with a shared `app/Core` foundation and feature modules under `app/Modules/*`.

## Runtime shape

- HTTP entry points:
  - `routes/web.php` for marketing/public pages
  - `routes/portal.php` for tenant portal (Inertia + React)
  - `routes/api.php` for REST/JSON APIs
- Admin UI:
  - Filament resources shipped per module
- Background work:
  - Horizon queues
  - outbox dispatch
  - scheduled automation runs
- Realtime:
  - Reverb + Echo

## Core layers

- `app/Core/Tenancy`: tenant context + RLS bootstrap + tenant model scope helpers.
- `app/Core/Modularity`: module discovery/registration.
- `app/Core/Rbac`: `FeatureGate` + permission registry.
- `app/Core/Audit`: activity log, redaction, hash-chain verification.
- `app/Core/Events`: transactional outbox and dispatch pipeline.
- `app/Core/Webhooks`: signed outbound delivery + retries.
- `app/Core/Workflows`: trigger/condition/action workflow engine.
- `app/Core/Ai`: SaaS guardrails around `laravel/ai` (middleware, provider resolver, registry).
- `app/Core/Billing`: tenant-aware usage meter sink.
- `app/Core/Compliance`: export/anonymization services.

## Data model approach

- Single database with `tenant_id` on tenant-scoped tables.
- Postgres RLS policies are enabled in production-targeted migrations.
- Eloquent global tenant scopes apply in app/runtime paths.
- Most feature models use `BelongsToTenant`.

## AI architecture

- Runtime AI uses official `laravel/ai` contracts and middleware.
- `BaseTenantAgent` layers middleware:
  - `AuthorizeTool`
  - `TokenBudget`
  - `RedactPii`
  - `PromptCache`
  - `MutationApproval`
  - `AuditTool`
- Conversations persist in `agent_conversations`/`agent_conversation_messages` with `tenant_id`.

## Cross-module contracts

- Modules are filesystem-discovered and self-contained.
- Shared primitives stay in `app/Core`.
- Module generators scaffold routes, AI folders, permissions, tests, and spec docs.
