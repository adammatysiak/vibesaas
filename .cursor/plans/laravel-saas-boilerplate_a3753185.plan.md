---
name: laravel-saas-boilerplate
overview: vibesaas — MIT-licensed Laravel 13 boilerplate for vibe-coding bespoke SaaS clones. Filament admin, Inertia+React+shadcn customer/portal, single-DB multi-tenancy with RLS + subdomain-per-tenant, in-tree modular monolith, triple AI layer on laravel/ai SDK (automations + in-app BYOK assistant + dev-time agent harness), subscription + usage-based billing, GDPR-ready, 5-locale i18n with AI-translations.
todos:
  - id: scaffold_laravel
    content: Bootstrap vibesaas (Laravel 13, PHP 8.3+, PHP-FPM+Nginx — no Octane). Add Pest, Larastan, Pint, PostgreSQL 16 + pgvector, Redis 7, Meilisearch, Reverb, Horizon, Sanctum, Fortify, Socialite, Cashier (Stripe), Stripe meters, Scout, Filament v3, Inertia+React+shadcn+Tailwind v4, laravel/ai SDK, Telescope, Pulse, Sentry Laravel SDK, Ollama dev container. Run vendor:publish for AiServiceProvider (agent_conversations tables). Add docker-compose.yml (postgres+pgvector, redis, meilisearch, reverb, mailpit, ollama, app) and saas:install command.
    status: completed
  - id: core_tenancy_rbac
    content: "Build app/Core: Tenancy (TenantContext, BelongsToTenant trait, RLS bootstrapper, ResolveTenant middleware, isolation tests), Modularity (ModuleManager, Manifest, discovery, ModuleServiceProvider), Rbac (FeatureGate over spatie/permission), Encryption (per-tenant DEK + KMS adapter + deterministic hashes), Audit (ActivityLogger + redaction)."
    status: completed
  - id: core_events_workflows_ai
    content: "Build app/Core: Events (transactional outbox + dispatcher), Webhooks (HMAC-signed outbound + retries + DLQ), Workflows (trigger/condition/action engine), Ai layer wrapping laravel/ai (TenantProviderResolver for BYOK credentials with Ollama-dev / gpt-5.5-instant-prod fallback, PromptCache middleware with Redis per-tenant 24h TTL, AuthorizeTool agent middleware for RBAC, MutationApproval middleware staging writes, AuditTool middleware, TokenBudget middleware, RedactPii middleware, ModuleAgentRegistry for per-module agent/tool discovery, Compliance integration for export/erase of agent_conversations)."
    status: completed
  - id: module_generator
    content: Implement php artisan make:module, make:module-agent (delegates to laravel/ai make:agent into the module folder), make:module-tool (delegates to make:tool), make:workflow, make:filament-resource --module=X with stubs/module/ scaffold. Generator wires routes, Filament resources, permissions, spec.md, tests.
    status: completed
  - id: auth_directory_billing
    content: "Build modules: Auth (Fortify+Sanctum+Socialite+2FA+magic link+SAML hook), Directory (tenants + multi-hierarchical orgs + invitations + switching, subdomain routing via ResolveTenant middleware), Billing (Cashier subscription tiers + Stripe meters for usage-based metering + free trial + dunning + customer portal; UsageEvent ingestion API; AI-token usage piped from TokenBudget middleware into Stripe meters as a built-in usage source)."
    status: completed
  - id: custom_fields_search_ai_hub
    content: "Build modules: CustomFields (JSONB per-entity custom fields + validators + admin UI + Scout indexer), Search (Scout+Meilisearch+JSONB), AiHub (per-tenant BYOK provider config encrypted at rest, tool/agent registry browser, mutation approval inbox, embedded assistant UI for Filament + Inertia using laravel/ai streaming + Vercel AI SDK protocol, embeddings + SimilaritySearch RAG, conversation browser over agent_conversations table)."
    status: completed
  - id: automations_module
    content: "Build Automations module: workflow builder UI in Filament, scheduled AI agent runs, event-driven AI agents (auto-categorize, auto-summarize, auto-respond, auto-tag) implemented as laravel/ai Agent classes, agent run history, mutation approval inbox, per-tenant token budget dashboard. Ship 6+ ready automations across CRM/Helpdesk."
    status: completed
  - id: business_modules
    content: "Build business modules: CRM (contacts, companies, deals, pipelines, activities, timeline), Catalog (products, variants, pricing, channels), OMS (orders, payments, refunds), Inventory (warehouses, stock, movements), Shipping (Shippo/EasyPost), Helpdesk (tickets, SLA), Notifications (mail + in-app + SMS via Vonage + Slack incoming-webhooks + outbound webhooks; per-channel routing rules), Webhooks admin (inbound + outbound)."
    status: completed
  - id: frontend_portal
    content: "Build Inertia + React + shadcn customer portal: marketing site, signup/login, tenant onboarding wizard, customer dashboard, billing portal, helpdesk portal, profile + 2FA, theming. Module-level Frontend/ folders auto-registered via Vite."
    status: completed
  - id: ai_dev_harness
    content: Author .ai/pre-prompt.md (canonical contract; explicitly mandates use of laravel/ai SDK primitives - Agent contracts, make:agent, make:tool, Promptable, RemembersConversations - and forbids hand-rolling LLM HTTP), AGENTS.md, CLAUDE.md, .cursor/rules/, .ai/skills/ (add-module, add-module-agent, add-module-tool, add-workflow, add-filament-resource), seed .ai/specs/ with SPECs for every shipped module.
    status: completed
  - id: i18n_compliance_observability
    content: "Build modules: I18n (5 shipped locales en/es/fr/de/pl for admin + portal + email; per-tenant default locale + per-user override; Filament localized; AI-translations sub-feature using laravel/ai SDK for bulk-translate-missing-keys with operator review/approve), Compliance (GDPR per-user data export JSON+CSV, right-to-be-forgotten cascading anonymization, cookie consent banner, configurable audit-log retention default 365d via prunable models, per-tenant data residency tag, hash-chained tamper-evident audit log option). Wire Telescope (dev), Pulse (prod), and Sentry SDK with breadcrumbs for tool calls and AI agent traces."
    status: completed
  - id: ci_cd_docs_demo
    content: Set up GitHub Actions (Pest, Larastan, Pint, Vitest, Playwright, composer/npm audit, Trivy, license policy, spec freshness, OpenAPI export, GDPR-export E2E test). Write docs (architecture, modules, RBAC, tenancy, AI layer, billing meters, i18n, GDPR, deployment). Ship demo seed + screenshots + 2-min video. Provide Docker prod compose + Railway template + VPS deploy script. Auto-publish OpenAPI spec to docs site.
    status: completed
isProject: false
---

# vibesaas — Laravel SaaS Vibe-Coding Boilerplate

> Project name: **`vibesaas`** · License: **MIT** · GitHub org: TBD by user.

## 1. Stack (locked)

- **Backend**: Laravel 13, PHP 8.3+, **PHP-FPM + Nginx** (no Octane — simpler, idiomatic, no shared-state footguns), Pest, Larastan
- **DB**: PostgreSQL 16 + `pgvector` (embeddings) + Row-Level Security
- **Cache/Queue/Locks**: Redis 7 + Laravel Horizon
- **Search**: Meilisearch via Laravel Scout
- **Realtime**: Laravel Reverb (WebSockets) + Echo
- **Admin**: Filament v3 (operator-facing, modular panels)
- **Customer / Portal**: Inertia.js + React 18 + shadcn/ui + Tailwind v4 + Vite
- **Auth**: Fortify (sessions) + Sanctum (SPA + token API) + Socialite (OAuth) + 2FA + SAML hook
- **Billing**: Laravel Cashier (Stripe). **Subscription tiers + usage-based metering via Stripe Meters** + free trial + dunning + customer portal. AI-token usage from `TokenBudget` middleware piped into Stripe meters as a first-class usage source.
- **AI**: Official **`laravel/ai` SDK** as the LLM substrate. Providers: OpenAI, Anthropic, Gemini, Azure, Bedrock, Groq, xAI, DeepSeek, Mistral, Ollama, OpenRouter, Cohere, ElevenLabs, Jina, VoyageAI. Built-in: agents, tools, structured output (JsonSchema), streaming (incl. Vercel AI SDK protocol), broadcasting, queueing, agent middleware, conversation persistence (`agent_conversations` / `agent_conversation_messages`), embeddings, reranking, files, vector stores, `SimilaritySearch` RAG tool, provider tools (`WebSearch`, `WebFetch`, `FileSearch`), failover, faking utilities. Pgvector used for app-side embeddings + `SimilaritySearch::usingModel()`.
  - **Default model**: local **Ollama** (`llama3.1:8b`) for zero-key dev (shipped in `docker-compose.yml`).
  - **Production fallback** when a tenant has not set BYOK: **`gpt-5.5-instant`** via shared platform key (operator-funded, billed back via usage meter).
  - **Prompt cache**: Redis-backed `PromptCache` agent-middleware keyed by `(tenant_id, agent_class, model, prompt_hash)`, 24h TTL, automatic invalidation when an agent's tools mutate referenced data.
  - **Test/CI**: SDK faking utilities (`Ai::fake(...)`) used everywhere.
- **i18n**: 5 shipped locales (`en`, `es`, `fr`, `de`, `pl`) for admin + portal + transactional emails. Per-tenant default locale + per-user override. **AI-translations** sub-feature: bulk-translate missing keys with operator review queue (laravel/ai Agent + structured output schema).
- **Notifications**: Mail + in-app (Reverb broadcast + bell-tray) + **SMS (Vonage)** + **Slack incoming-webhooks** + outbound webhooks. Routing rules per tenant.
- **Observability**: Laravel **Telescope** (local/dev), Laravel **Pulse** (prod), **Sentry Laravel SDK** (errors + perf + AI tool-call breadcrumbs); BYO DSN.
- **API**: REST + JSON:API only. **OpenAPI 3.1** spec auto-generated from JSON:API resources + Filament resource policies; published at `/docs/openapi.json`. No GraphQL (out of scope).
- **Compliance**: **GDPR-ready** — per-user data export (JSON + CSV bundle), right-to-be-forgotten cascading anonymization, cookie consent banner, configurable audit-log retention (default 365 days via prunable models), per-tenant `data_residency` tag.
- **Multi-tenancy**: Single-DB, `tenant_id` + `organization_id` columns, Postgres RLS, global scopes; **subdomain-only** routing (`{tenant}.app.test`) — no per-tenant theming or custom domains in v1.
- **Modules**: In-tree under `app/Modules/<Name>/`, registered via `ModuleServiceProvider` registry
- **CI/CD**: GitHub Actions (lint, Pest, Larastan, Vitest, Playwright, composer/npm audit, Trivy, license policy, spec freshness, OpenAPI export, GDPR-export E2E test), Docker Compose for dev, Railway/VPS deploy guides

## 2. Repository layout

```
.
|-- app/
|   |-- Core/                   # framework primitives shared by all modules
|   |   |-- Tenancy/            # TenantContext, ResolvesTenant (subdomain), scopes, RLS bootstrapper
|   |   |-- Modularity/         # ModuleManager, Manifest, registry, discovery
|   |   |-- Rbac/               # FeatureGate, role/permission/feature-flag service
|   |   |-- Encryption/         # field-level encrypter, deterministic hash, KMS adapter
|   |   |-- Audit/              # ActivityLogger, redaction hooks, hash-chain option
|   |   |-- Events/             # Outbox, transactional event dispatcher
|   |   |-- Workflows/          # Workflow engine (triggers/conditions/actions)
|   |   |-- Ai/                 # SaaS layer over laravel/ai:
|   |   |                       #   - TenantProviderResolver (BYOK; Ollama/gpt-5.5-instant fallbacks)
|   |   |                       #   - AgentMiddleware/{ Authorize, TokenBudget, RedactPii,
|   |   |                       #     PromptCache, MutationApproval, AuditTool }
|   |   |                       #   - ModuleAgentRegistry, BaseTenantAgent
|   |   |-- Webhooks/           # HMAC-signed outbound delivery + retries
|   |   |-- Search/             # Scout glue + JSONB indexer for custom fields
|   |   |-- CustomFields/       # JSONB custom-field service + admin UI
|   |   |-- Api/                # JSON:API resource base, OpenAPI exporter
|   |   |-- Compliance/         # GDPR exporter, RTBF anonymizer, retention pruner, residency
|   |   |-- I18n/               # locale resolver, translatable trait, AI-translation pipeline
|   |   `-- Observability/      # Sentry breadcrumbs, Pulse cards for AI/billing/queues
|   |-- Modules/
|   |   |-- Auth/               # core, ships first
|   |   |-- Directory/          # tenants + organizations tree, subdomain routing
|   |   |-- Billing/            # Cashier + Stripe meters, plans, usage, dunning
|   |   |-- I18n/               # 5 locales + AI-translations review queue
|   |   |-- Compliance/         # GDPR export / RTBF / consent / retention / residency
|   |   |-- Crm/                # contacts, companies, deals, pipelines, activities
|   |   |-- Catalog/            # products, variants, pricing
|   |   |-- Oms/                # orders, payments, shipments, refunds
|   |   |-- Inventory/          # warehouses, stock, movements
|   |   |-- Shipping/           # carriers, rates, labels, tracking
|   |   |-- Helpdesk/           # tickets, threads, SLA
|   |   |-- Notifications/      # mail, in-app, SMS (Vonage), Slack, webhook
|   |   |-- AiHub/              # provider config, tools registry, assistant UI
|   |   `-- Automations/        # workflows, scheduled AI jobs, agent runs
|-- bootstrap/providers.php     # registers Core\Modularity\ModuleServiceProvider
|-- resources/js/               # Inertia + React + shadcn (portal & marketing)
|-- routes/
|   |-- web.php                 # marketing site
|   |-- portal.php              # customer Inertia portal
|   |-- api.php                 # public REST/JSON:API
|   `-- channels.php
|-- database/migrations/        # only framework-level migrations live here
|-- docker-compose.yml          # postgres + redis + meilisearch + reverb + mailpit
|-- .ai/
|   |-- pre-prompt.md           # canonical contract; agents MUST read first
|   |-- AGENTS.md
|   |-- specs/                  # SPEC-{YYYY-MM-DD}-{title}.md
|   `-- skills/                 # reusable agent skills (add-module, add-resource, ...)
|-- .cursor/rules/              # Cursor rules mirroring the contract
|-- CLAUDE.md                   # mirror for Claude Code
|-- AGENTS.md                   # codex / generic agents entry point
|-- stubs/module/               # generator stubs (used by make:module)
`-- .github/workflows/ci.yml
```

## 3. Module skeleton (the contract)

Every module is identical in shape so AI agents (and humans) always know where to put code. Generated by `php artisan make:module Crm`.

```
app/Modules/<Name>/
  module.json              # id, version, dependencies, capabilities
  Manifest.php             # typed metadata + register hooks
  ModuleServiceProvider.php
  Models/
  Policies/
  Http/
    Controllers/
    Requests/
    Resources/             # JSON:API resources
    Routes/{api,web,portal}.php
  Filament/
    Resources/             # admin CRUD
    Widgets/
    Pages/
  Database/
    Migrations/
    Seeders/
    Factories/
  Events/                  # domain events (transactional outbox)
  Listeners/
  Jobs/
  Workflows/               # YAML/PHP workflow definitions
  Ai/                      # uses laravel/ai SDK primitives
    Agents/                # implements Laravel\Ai\Contracts\Agent (+ Conversational,
                           #   HasTools, HasStructuredOutput, HasMiddleware as needed)
    Tools/                 # implements Laravel\Ai\Contracts\Tool
    Middleware/            # module-specific agent middleware (optional)
  Permissions/permissions.php
  Settings/settings.php    # spatie/laravel-settings
  Console/Commands/
  Frontend/                # React components used by portal pages
  Tests/{Unit,Feature}/
  docs/spec.md             # SPEC the agent reads before editing
  README.md
```

**Registration**: `ModuleManager::register('crm')` is generated automatically by the generator; discovery is filesystem-driven so adding a folder + service provider is enough.

## 4. Multi-tenancy + RBAC + encryption

- `TenantContext` (request-scoped singleton) populated by `ResolveTenant` middleware via subdomain / header / JWT claim.
- `BelongsToTenant` trait + global scope on every tenant-scoped model; safety net is **Postgres RLS** policy `tenant_isolation` keyed off a session GUC `app.current_tenant` set by `RlsBootstrapper` per-connection.
- Negative tests: `php artisan test --group=tenant-isolation` proves cross-tenant reads/writes are blocked at both layers.
- **RBAC**: roles + permissions + feature flags. Builds on `spatie/laravel-permission` plus our `FeatureGate` for tenant-scoped feature toggles. Filament panels and Inertia routes both consult `FeatureGate::allows()`.
- **Field-level encryption**: `EncryptsAttributes` trait, encryption map managed in admin (which columns + custom fields). AES-GCM via per-tenant DEK from KMS/Vault adapter (default driver: derived-key from `APP_KEY`, swappable to AWS KMS / HashiCorp Vault). Deterministic `*_hash` columns auto-generated for lookups (e.g. `email_hash`).

## 5. AI layer (three modes, one substrate)

The substrate is the official **`laravel/ai` SDK**. We do not reinvent providers, agents, tools, structured output, streaming, conversations, embeddings, or vector stores — the SDK already ships all of that. Our job is the **SaaS-specific wrapper**: per-tenant credentials, RBAC + audit + mutation-approval middleware, token budgets, and module-aware agent/tool discovery.

```mermaid
flowchart LR
  subgraph DevTime["Dev-time harness"]
    PrePrompt[".ai/pre-prompt.md (mandates laravel/ai SDK)"]
    Specs[".ai/specs/*.md"]
    Skills[".ai/skills/*"]
    CursorRules[".cursor/rules/*.mdc"]
    Generators["artisan make:module / make:module-agent / make:module-tool / make:workflow"]
  end

  subgraph Runtime["Runtime AI (laravel/ai + SaaS wrapper)"]
    SDK["laravel/ai SDK: Agent + Tool + Promptable"]
    TPR["TenantProviderResolver (per-tenant BYOK)"]
    MW["Agent middleware chain: Authorize -> TokenBudget -> RedactPii -> MutationApproval -> AuditTool"]
    Approval["Mutation Approval inbox (staged writes)"]
    Embed["pgvector + SimilaritySearch::usingModel"]
    Convo[("agent_conversations + agent_conversation_messages")]
    Assistant["Filament + Inertia assistant UIs (Vercel AI SDK stream protocol)"]
  end

  subgraph Auto["Automation-first"]
    Triggers["Event / Schedule / Webhook triggers"]
    Workflow["Workflow engine"]
    Actions["Actions: prompt Agent, send email, create record, webhook"]
    Queued["queue() / broadcastOnQueue() Agent runs"]
  end

  Generators --> ModuleSkeleton["app/Modules/<X>/Ai/{Agents,Tools}"]
  ModuleSkeleton --> SDK

  Triggers --> Workflow --> Actions --> SDK
  Assistant --> SDK
  SDK --> MW
  MW --> Approval --> DB[("Postgres")]
  MW --> Audit[("Audit log")]
  TPR --> SDK
  Embed --> SDK
  SDK --> Convo
  Queued --> SDK
```

### 5.1 Dev-time harness (Orbiteus + Mercato style)
- Canonical `.ai/pre-prompt.md` explicitly mandates: implement agents as `Laravel\Ai\Contracts\Agent` with `Promptable`; implement tools as `Laravel\Ai\Contracts\Tool`; persist conversations with `RemembersConversations`; do RAG with `SimilaritySearch::usingModel()`; never hand-roll provider HTTP clients.
- Dated specs (`.ai/specs/{YYYY-MM-DD}-*.md`), `AGENTS.md`, `CLAUDE.md`, `.cursor/rules/`.
- First-class generators: `php artisan make:module Crm`, `make:module-agent Crm/DealCoach` (delegates to the SDK's `make:agent` placing the file at `app/Modules/Crm/Ai/Agents/DealCoach.php`), `make:module-tool Crm/FindDeals`, `make:workflow`, `make:filament-resource --module=Crm`.

### 5.2 In-app assistant (Mercato style, on top of the SDK)
- **BYOK per tenant**: the SDK reads provider credentials from `config/ai.php`. We override resolution at runtime via a custom provider factory (`TenantProviderResolver`) that reads encrypted per-tenant keys from `tenant_ai_credentials` and binds them into the resolved provider for the current request. Operators paste their OpenAI/Anthropic/Gemini keys in the AiHub UI; keys are encrypted at rest with the field-level encryption layer.
- **Module-aware discovery**: `ModuleAgentRegistry` collects every class under `app/Modules/*/Ai/Agents/*` and `app/Modules/*/Ai/Tools/*` and surfaces them in the AiHub admin so operators can enable/disable/configure each one per tenant.
- **RBAC + audit + approval as agent middleware** (using the SDK's `HasMiddleware` contract — every shipped agent extends a `BaseTenantAgent` that includes this chain by default):
  1. `AuthorizeTool` — before any tool's `handle()`, checks the current user's policy on the tool's declared resource. AI runs use the same `Gate` as humans.
  2. `TokenBudget` — enforces per-tenant monthly token limits; rejects with friendly error when exceeded.
  3. `RedactPii` — redacts encrypted-field values from prompts before they leave the server.
  4. `MutationApproval` — for tools tagged `mutates: true`, the tool's effect is **staged** to `mutation_approvals` instead of executing. Operator approves/rejects in the Mutation Approval inbox; on approve, the SDK tool replays via the same dispatch path.
  5. `AuditTool` — appends every tool call (with redacted args + result) to the activity log.
- **Streaming UI**: Inertia/React assistants stream via the SDK's `usingVercelDataProtocol()`, which is natively understood by the Vercel AI SDK React hooks (`useChat`, `useCompletion`) — zero custom protocol code on the frontend.
- **Conversation persistence**: every `BaseTenantAgent` uses `RemembersConversations`. We add a `tenant_id` column to `agent_conversations` via a follow-up migration + global scope so tenant isolation extends to conversation history.
- **RAG**: `SimilaritySearch::usingModel(EmbeddedDocument::class, 'embedding')` with a `query` closure scoped to `tenant_id`. Embeddings generated via the SDK's `Embeddings` API and stored in pgvector columns.

### 5.3 Automation-first (the user's primary axis)
- A Workflow engine in `app/Core/Workflows`. Triggers = domain event (from outbox), cron, or inbound webhook.
- Actions are first-class: `PromptAgentAction` invokes any registered agent (sync, queued via `->queue()`, or streamed-and-broadcast via `->broadcastOnQueue()`); plus `SendEmailAction`, `CreateRecordAction`, `CallWebhookAction`, `RunToolAction`.
- Shipped automations (each is a small Agent class + a workflow definition):
  - `Helpdesk\Ai\Agents\TicketTriageAgent` — auto-categorize + assign on `TicketCreated`.
  - `Helpdesk\Ai\Agents\ReplyDrafterAgent` — draft reply suggestion staged for human approval.
  - `Crm\Ai\Agents\ThreadSummarizerAgent` — daily Beat-style scheduled summary per pipeline.
  - `Crm\Ai\Agents\DealTaggerAgent` — auto-tag deals by description/notes.
  - `Oms\Ai\Agents\OrderAnomalyAgent` — flag suspicious orders.
  - `Notifications\Ai\Agents\WeeklyDigestAgent` — per-tenant weekly digest.

### Critical invariant
**Both human users and AI agents go through the same Policy + Audit pipeline.** Tool authorization is the chokepoint: the SDK calls `Tool::handle()`, our `AuthorizeTool` agent middleware runs first and checks `Gate::forUser($currentUser)->authorize(...)`. No backdoor writes — and mutating tools are additionally staged behind operator approval.

## 6. Events, jobs, webhooks

- Transactional **outbox** table (`outbox_events`) drained by Horizon worker; guarantees at-least-once delivery of domain events.
- Outbound **webhooks**: HMAC-SHA256 signed, exponential backoff, dead-letter queue, replay UI in admin.
- Realtime: Reverb broadcasts on tenant-scoped private channels; portal subscribes via Echo.

## 7. Out-of-the-box modules (priority order)

1. `Auth` - login, register, email verify, password reset, 2FA (TOTP + recovery), Socialite, magic link, SAML hook
2. `Directory` - tenants, organization tree (multi-hierarchical), users, invitations, tenant switching, **subdomain resolver**
3. `Rbac` - roles, permissions, feature flags admin (extends Spatie)
4. `Billing` - Cashier subscription tiers + **Stripe Meters usage-based metering**, free trial, dunning, customer portal, Stripe Tax. Built-in usage sources: AI tokens, API requests, custom-defined.
5. `Encryption` - field-level encryption admin
6. `I18n` - 5 locales (en/es/fr/de/pl) for admin + portal + email; per-tenant default + per-user override; **AI-translations** queue (laravel/ai Agent w/ structured output, operator review/approve)
7. `Compliance` - GDPR data export (JSON+CSV), right-to-be-forgotten flow, cookie consent banner, audit-log retention pruner (default 365d), `data_residency` tag, hash-chained audit log (opt-in)
8. `CustomFields` - JSONB custom fields per entity with admin UI + validators
9. `AiHub` - per-tenant BYOK (OpenAI/Anthropic/Gemini/Ollama/...), tool registry browser, mutation approval inbox, conversation browser, token-budget dashboard, embeddings settings
10. `Automations` - workflow builder + scheduled AI agent runs + agent run history
11. `Crm` - contacts, companies, deals/pipelines, activities, notes, timeline
12. `Catalog` - products, variants, prices, channels
13. `Oms` - orders, line items, payments, refunds
14. `Inventory` - warehouses, stock, movements
15. `Shipping` - carriers (Shippo/EasyPost adapters), rates, labels, tracking
16. `Helpdesk` - tickets, threads, SLA, AI auto-categorize/draft-reply
17. `Notifications` - mail + in-app (Reverb bell-tray) + **SMS (Vonage)** + **Slack incoming-webhooks** + outbound webhooks; per-tenant routing rules
18. `Webhooks` - admin UI for inbound + outbound webhooks
19. `Search` - Scout + Meilisearch + JSONB indexer

## 7.5 Cross-cutting decisions

### Billing (subscription + usage)
- Plans modeled in `billing.plans` + `billing.plan_features`; Stripe products/prices synced via `php artisan billing:sync`.
- Usage-based metering through **Stripe Meters**: `UsageEvent` aggregator queues per-second batches into Stripe.
- Built-in usage sources:
  - `ai.tokens.input` / `ai.tokens.output` — emitted by the `TokenBudget` agent middleware after every laravel/ai response (uses `$response->usage`).
  - `api.requests` — emitted by an `ApiRequestMeter` middleware on `routes/api.php`.
  - Custom — modules call `UsageMeter::record('crm.contacts.imported', $count)`.
- Free trial, dunning emails (translated via I18n), and Stripe-hosted customer portal pre-wired.

### Default LLM + caching
- `docker-compose.yml` ships an `ollama` service pre-pulled with `llama3.1:8b`. `config/ai.php` defaults to provider `ollama` so `php artisan saas:install` works without any API key.
- Production: when `tenant_ai_credentials` row missing, fall back to a platform-funded `gpt-5.5-instant` key (operator-set in `.env`); fallback usage is metered to `ai.tokens.platform-fallback` and billed back to the tenant via the usage meter.
- `PromptCache` agent middleware hits Redis with key `ai:cache:{tenant_id}:{agent}:{model}:{sha256(prompt+messages)}`. TTL 24h. Skipped automatically for streaming responses, tool-call responses, and agents whose tools have `mutates: true`.
- All tests use `Ai::fake()` from the SDK; no live LLM calls in CI.

### Notifications
- One `Notifiable` recipient = User or Tenant; channels: `mail`, `database` (in-app bell-tray + Reverb broadcast), `vonage` (SMS), `slack` (incoming webhook URL stored encrypted), `webhook` (HMAC-signed outbound).
- Filament UI for per-tenant routing rules: e.g. "On `OrderShipped`, send mail + Slack to #ops". Rules live in `notification_routes` table.

### Observability
- **Telescope**: enabled in `local`/`dev` only; tenant-aware tag filter so devs see one tenant at a time.
- **Pulse**: prod dashboard with custom recorders for AI tool calls (latency + tokens + cost), Stripe meter lag, queue depth, RLS-violation attempts.
- **Sentry Laravel SDK**: BYO `SENTRY_LARAVEL_DSN`. Breadcrumbs auto-added by an agent middleware so AI agent runs (provider, model, tool calls, mutation-approval IDs) appear on every captured exception. `tenant_id` set as Sentry tag.

### i18n
- `lang/{locale}/` per-locale files for core; modules ship their own `Modules/<X>/lang/{locale}/`.
- `Translatable` trait stores translatable columns as JSONB (`{en: "...", pl: "..."}`).
- **AI-translations**: `I18n\Ai\Agents\TranslationAgent` (laravel/ai, structured output schema = key->translation map) reviews missing keys; results land in a Filament approval queue. Once approved, written to lang files and deployed via `php artisan i18n:publish`.
- Locale resolved per request: `?locale=` → user pref → tenant default → app default.

### Compliance (GDPR-ready)
- `php artisan compliance:export {user}` produces a ZIP (JSON + CSVs) covering all tenant-scoped data the user owns or is associated with. Each module declares an `Exporter` class; the `Compliance` core orchestrates.
- `php artisan compliance:forget {user}` runs a cascading anonymizer; PII replaced with deterministic hashes so referential integrity & audit log are preserved while content becomes unreadable.
- Cookie consent banner (Inertia component) + `consent_log` table.
- Retention: `prunable` models with default 365d for activity log; per-tenant override stored in settings.
- `data_residency` tag on `tenants` (e.g. `eu`, `us`) — currently informational; reserved for future region-pinning.

## 8. Admin (Filament) + Portal (Inertia/React)

- **Filament**: one operator panel + per-tenant tenant panel; each module ships its own `Filament/Resources` registered via the module service provider.
- **Inertia + React + shadcn/ui**: customer portal under `routes/portal.php` with Tailwind v4. Marketing/landing under `routes/web.php`. Shared `resources/js/components/ui/*` from shadcn. Module-specific React components live in `app/Modules/<Name>/Frontend/` and are auto-registered via Vite glob import.

## 9. CI/CD + DX

- `docker-compose.yml`: **postgres+pgvector**, redis, meilisearch, reverb, mailpit, **ollama** (with `llama3.1:8b` pre-pulled), app (php-fpm) + nginx.
- One-command bootstrap: `php artisan saas:install` (migrate, seed demo tenant on `acme.localhost`, create admin, install demo CRM data, optional `--stresstest`, runs Ai::fake-validated smoke tests).
- GitHub Actions: Pest, Larastan level 8, Pint, Vitest, Playwright (E2E on the admin + portal), `composer audit`, npm audit, Trivy, license policy (no GPL), spec freshness check, **OpenAPI export diff**, **GDPR-export E2E test** (creates user → exports → asserts ZIP contents → deletes → asserts anonymized).
- Deployment guides: Docker production compose, Railway one-click, generic VPS with Forge-style script.
- Sentry release tracking + source-map upload pre-wired in CI.

## 10. High-level architecture

```mermaid
flowchart TB
  Browser["Browser"] --> Marketing["routes/web.php (marketing)"]
  Browser --> Portal["routes/portal.php (Inertia + React)"]
  Browser --> AdminPanel["Filament admin"]
  Mobile["Mobile / 3rd-party"] --> Api["routes/api.php (Sanctum)"]

  Marketing --> Laravel["Laravel 13 core"]
  Portal --> Laravel
  AdminPanel --> Laravel
  Api --> Laravel

  Laravel --> Tenancy["TenantContext + RLS"]
  Tenancy --> Modules["app/Modules/* (registered via ModuleManager)"]
  Modules --> DB[("Postgres 16 + pgvector")]
  Modules --> Redis[("Redis: cache / queue / locks")]
  Modules --> Search[("Meilisearch")]

  Modules --> Outbox["Outbox events"]
  Outbox --> Horizon["Horizon workers"]
  Horizon --> Webhooks["Outbound HMAC webhooks"]
  Horizon --> Workflows["Workflow engine"]
  Horizon --> AgentRuns["Queued laravel/ai Agent runs"]

  AgentRuns --> SDK["laravel/ai SDK"]
  Assistant["In-app assistant (Vercel stream)"] --> SDK
  Workflows --> SDK
  SDK --> MW["Agent middleware: Authorize / TokenBudget / RedactPii / MutationApproval / AuditTool"]
  MW --> Policies["RBAC + Policies"]
  MW --> Audit[("Audit log")]
  MW --> DB
  SDK --> Convos[("agent_conversations")]
```

## 11. Open-source posture

- License **MIT**, repo `<org>/<name>` on GitHub.
- `CONTRIBUTING.md` with branching (`main`, `develop`, `feat/*`), spec-first PR checklist.
- `AGENTS.md` + `.cursor/rules/` so contributors using AI follow the same conventions.
- Public roadmap in `docs/ROADMAP.md`; release notes via Changesets-style `CHANGELOG.md`.
- Demo deploy + screenshots gallery + 2-min tutorial video.
