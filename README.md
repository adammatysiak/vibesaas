# vibesaas

**vibesaas** is an MIT-licensed Laravel 13 boilerplate for building custom SaaS, CRM, ERP, commerce, helpdesk, portal, and internal business tools quickly with AI coding agents.

The goal is simple: start with the boring 80% already decided and implemented, then use Laravel, Filament, Inertia/React, and AI agents to build the last 20% that makes a client's application unique.

vibesaas is designed for projects where the client wants code ownership instead of paying per-seat SaaS licenses forever.

## Documentation Hub

Start here based on your role:

- 2-minute install: `docs/install-2min.md`
- Developer handbook (features + workflows): `docs/developer-handbook.md`
- Agent implementation contract: `docs/agent-playbook.md`
- Architecture and module map: `docs/architecture.md`, `docs/modules.md`

## Onboarding Paths (Start Here)

Pick one path first, then branch out.

| Goal | Start here | Why |
|---|---|---|
| Get the app running in minutes (first run) | `docs/install-2min.md` + `scripts/install-2min.sh` / `scripts/install-2min.ps1` | Fastest way to see working tenancy, demo data, and admin UI. |
| Build a feature in an existing domain | `docs/developer-handbook.md` + `app/Modules/<Name>/docs/spec.md` | Keeps you aligned with the owning module contract and existing architecture. |
| Add a new domain/module | `php artisan make:module <Name>` (then read generated module docs) | Avoids hand-written scaffolding drift and keeps conventions consistent. |
| Run production-like services locally | `docker compose up -d postgres redis meilisearch mailpit ollama` | Mirrors infra behavior for queue/search/cache/integration work. |

Recommended first hour:

1. Run 2-minute install and log in as demo admin.
2. Open `docs/modules.md` and choose the owning module for your change.
3. Read `.ai/pre-prompt.md` and that module's `docs/spec.md`.
4. Implement the smallest vertical slice and run `php artisan test`.

## What You Can Build

Use vibesaas as the foundation for:

- Custom CRM systems with your own pipelines, customer records, activities, and automations.
- ERP and operations portals for orders, stock, production, services, workflows, and reporting.
- Helpdesk and customer support tools with AI triage and AI reply drafts.
- B2B ordering portals, catalogs, and lightweight commerce backends.
- Internal tools that replace per-seat SaaS products.
- Customer, vendor, employee, or partner portals.
- AI-enabled business systems with tenant-specific provider keys, workflows, and tool calls.

## Stack

- **Backend**: Laravel 13, PHP 8.3+, PHP-FPM + Nginx
- **Admin**: Filament 4
- **Portal / Frontend**: Inertia.js, React, Tailwind CSS 4, shadcn-style primitives
- **Database**: PostgreSQL 16 + pgvector in Docker, SQLite for simple local tests
- **Queues / Cache**: Redis + Laravel Horizon
- **Realtime**: Laravel Reverb
- **Search**: Laravel Scout + Meilisearch
- **AI**: Official `laravel/ai` SDK with agents, tools, middleware, streaming, structured output, embeddings, and conversation persistence
- **Billing**: Laravel Cashier + Stripe subscriptions and usage meters
- **Observability**: Telescope, Pulse, Sentry SDK hooks
- **Testing / Quality**: Pest, PHPUnit, Larastan, Pint, TypeScript, Playwright

## Main Features

### Multi-Tenancy

vibesaas uses single-database tenancy with:

- `tenant_id` and optional `organization_id` columns
- `TenantContext`
- subdomain resolution through `ResolveTenant`
- tenant-aware Eloquent scope helpers
- PostgreSQL RLS migration hooks for production isolation
- a tenant isolation test group

### Modular Monolith

Application code lives in modules under:

```text
app/Modules/<ModuleName>/
```

Each module can contain its own models, policies, routes, controllers, resources, Filament resources, React portal components, migrations, seeders, jobs, listeners, events, workflows, AI agents, AI tools, permissions, and docs.

Existing modules include:

- `Auth`
- `Directory`
- `Billing`
- `Rbac`
- `Encryption`
- `I18n`
- `Compliance`
- `CustomFields`
- `Search`
- `AiHub`
- `Automations`
- `Crm`
- `Catalog`
- `Oms`
- `Inventory`
- `Shipping`
- `Helpdesk`
- `Notifications`
- `Webhooks`

### AI-Native Foundation

Runtime AI is built on the official `laravel/ai` SDK. vibesaas adds SaaS-specific conventions:

- `BaseTenantAgent`
- per-tenant AI credential model
- module agent and tool registry
- prompt cache middleware
- token budget / usage metering middleware
- audit middleware
- mutation approval hooks
- RAG-ready embedded document model
- default automation agents for CRM, helpdesk, orders, and notifications

Development-time AI guidance is included in:

- `.ai/pre-prompt.md`
- `.ai/specs/`
- `.ai/skills/`
- `.cursor/rules/vibesaas.mdc`
- `AGENTS.md`
- `CLAUDE.md`

AI coding agents should read `.ai/pre-prompt.md` before changing code.

### Billing

Billing includes subscription plans, Stripe Cashier integration, usage events, Stripe meter reporting, default AI/API meters, and the `billing:sync` command.

### Automations

Automations are stored as tenant-scoped workflows and can trigger AI agents or workflow actions.

Seeded examples:

- ticket triage
- support reply drafting
- CRM thread summary
- deal tagging
- order anomaly detection
- weekly tenant digest

Commands:

```bash
php artisan automations:seed
php artisan automations:run
php artisan automations:run daily
```

### GDPR / Compliance

Compliance helpers include data export, anonymization, audit logs, configurable retention docs, and a tenant `data_residency` tag.

Commands:

```bash
php artisan compliance:export {user}
php artisan compliance:forget {user}
```

## Project Layout

```text
app/
  Core/                 Shared framework primitives
  Modules/              Business and platform modules
resources/js/
  Layouts/              Shared React layouts
  Pages/                Inertia pages
routes/
  web.php               Marketing routes
  portal.php            Tenant/customer portal routes
  api.php               REST / JSON API routes
.ai/
  pre-prompt.md         AI coding-agent contract
  specs/                Design specs
  skills/               Agent workflow notes
docs/                   Human documentation
docker/                 PHP-FPM and Nginx Docker files
```

## Spec-Driven Workflow (How To Work Here)

vibesaas is spec-first. Treat specs as implementation contracts, not optional notes.

1. Identify the owning module for the change and read `app/Modules/<Name>/docs/spec.md`.
2. Update that module spec first (or add a cross-cutting spec in `.ai/specs/YYYY-MM-DD-<topic>.md`).
3. Generate scaffolding before writing files manually:
   - `php artisan make:module <Name>`
   - `php artisan make:module-agent <Module>/<AgentName>`
   - `php artisan make:module-tool <Module>/<ToolName>`
   - `php artisan make:workflow <Module> <workflow-name>`
   - `php artisan make:filament-resource <ResourceName> --module=<Module>`
4. Keep code inside `app/Modules/<Name>/` unless it is a true shared primitive for `app/Core/`.
5. Add or update tests with the change (`Ai::fake(...)` for AI tests), then run quality checks.

Definition of done for contributors and coding agents:

- Spec updated.
- Tenant scope and authorization explicit.
- AI integration uses `laravel/ai` contracts only.
- Tests pass locally.

## Creating Apps on vibesaas

Most new features should be built as modules.

Create a module:

```bash
php artisan make:module Projects
```

Create a module AI agent:

```bash
php artisan make:module-agent Projects/ProjectSummaryAgent
```

Create a module AI tool:

```bash
php artisan make:module-tool Projects/FindProjects
```

Create a workflow:

```bash
php artisan make:workflow Projects summarize-overdue-projects
```

Recommended workflow:

1. Read `.ai/pre-prompt.md`.
2. Add or update a spec in `.ai/specs/`.
3. Generate a module or module artifact with Artisan.
4. Add models, migrations, routes, policies, and tests inside the module.
5. Expose admin UI through Filament resources.
6. Expose customer UI through Inertia pages or `app/Modules/<Module>/Frontend`.
7. Add AI agents/tools only through `laravel/ai` SDK primitives.
8. Run tests and static checks.

## Local Installation

### Requirements

- PHP 8.3+
- Composer
- Node.js 22+ recommended
- Docker Desktop recommended for Postgres, Redis, Meilisearch, Mailpit, and Ollama

### 2-Minute Quick Install (Recommended)

macOS / Linux:

```bash
bash scripts/install-2min.sh
```

Windows (PowerShell):

```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\install-2min.ps1
```

This flow configures `.env`, installs dependencies, runs `saas:install`, and prepares demo login in one command.

### Manual Install (Step-by-Step)

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

On Windows, Horizon depends on Linux-only PHP extensions (`pcntl`, `posix`). The included Docker image provides those extensions for queue workers. If Composer complains on native Windows, install using:

```bash
composer install --ignore-platform-req=ext-pcntl --ignore-platform-req=ext-posix --ignore-platform-req=ext-intl
```

### Start Infrastructure

```bash
docker compose up -d postgres redis meilisearch mailpit ollama
```

Optional full Docker stack:

```bash
docker compose up -d --build
```

### Install the App

```bash
php artisan saas:install
```

Default demo login:

```text
admin@example.com / admin1234
```

Default demo tenant:

```text
acme.localhost
```

### Frontend

```bash
npm run dev
```

Build production assets:

```bash
npm run build
```

If your shell resolves an older bundled Node.js, call Node 22 directly or adjust your `PATH`.

## Useful Commands

```bash
php artisan about
php artisan saas:install
php artisan demo:seed
php artisan rbac:sync
php artisan billing:sync
php artisan automations:seed
php artisan automations:run
php artisan outbox:drain
php artisan openapi:export
php artisan compliance:export 1
php artisan compliance:forget 1
npm run demo:video
```

## Quality Checks

```bash
php artisan test
php vendor/bin/pint --test
php vendor/bin/phpstan analyse --memory-limit=1G
npm run typecheck
npm run build
composer audit
npm audit --audit-level=moderate
```

## API

The API is REST / JSON-first. OpenAPI output is generated with:

```bash
php artisan openapi:export
```

The exported file is written to:

```text
public/docs/openapi.json
```

Automatic docs-site publishing is configured in:

```text
.github/workflows/docs-site.yml
```

## Deployment

Included deployment assets:

- `docker-compose.yml` for local development
- `docker-compose.prod.yml` for production-style Compose deployments
- `docker/php/Dockerfile`
- `docker/nginx/default.conf`
- `railway.json`
- `scripts/deploy-vps.sh`

Production notes:

- Use PostgreSQL + pgvector, not SQLite.
- Run queue workers with Horizon on Linux.
- Set real Stripe, Sentry, mail, SMS, Slack, and AI provider secrets.
- Rotate the demo admin password immediately.
- Configure tenant DNS for subdomains.

## Documentation

See:

- `docs/README.md`
- `docs/install-2min.md`
- `docs/developer-handbook.md`
- `docs/agent-playbook.md`
- `docs/architecture.md`
- `docs/modules.md`
- `docs/tenancy.md`
- `docs/rbac.md`
- `docs/ai-layer.md`
- `docs/deployment.md`
- `docs/billing-meters.md`
- `docs/gdpr.md`
- `docs/i18n.md`
- `docs/demo.md`
- `docs/video/README.md`
- `docs/ROADMAP.md`
- `CONTRIBUTING.md`
- `SECURITY.md`
- `SUPPORT.md`
- `CHANGELOG.md`
- `.ai/specs/`

## License

MIT.

## Need a Vibe-Coded SaaS Build?

If you want a vibe-coded SaaS built with this boilerplate or need other programming services, contact the author at `adam.matysiak[at]gmail.com`.
