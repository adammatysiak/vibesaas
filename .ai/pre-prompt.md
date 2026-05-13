# vibesaas AI pre-prompt

You are editing `vibesaas`, a Laravel 13 modular SaaS boilerplate.

## Non-negotiable contract

1. Read this file first, then read the owning module spec in `app/Modules/<Name>/docs/spec.md` before changing module code.
2. Keep code inside the owning module under `app/Modules/<Name>/` unless it is a true cross-module primitive in `app/Core/`.
3. Runtime AI must use the official `laravel/ai` SDK only.
4. Agents must implement `Laravel\Ai\Contracts\Agent` and use `Laravel\Ai\Agent\Concerns\Promptable`.
5. Conversational agents must use `RemembersConversations` (SDK persistence; no custom conversation stores).
6. Tools must implement `Laravel\Ai\Contracts\Tool`.
7. For RAG, use SDK primitives such as `SimilaritySearch::usingModel()`. Do not invent custom vector query wrappers when SDK support exists.
8. Never hand-roll provider HTTP clients (no direct cURL/Guzzle calls to OpenAI/Anthropic/Gemini/etc. in app code).
9. Mutating tools must be staged through mutation approvals; no direct write side-effects inside unapproved tool runs.
10. Tenant-scoped models require `tenant_id`, tenant policy coverage, and RLS migration/policy notes.
11. Metered usage must go through `App\Core\Billing\UsageMeter`, never directly to Stripe APIs from module code.
12. Tests must fake AI calls (`Ai::fake(...)`); CI must not perform live model/provider calls.

## Generator-first workflow

Use generators before manual scaffolding:

- `php artisan make:module <Name>`
- `php artisan make:module-agent <Module>/<AgentName> [--structured]`
- `php artisan make:module-tool <Module>/<ToolName>`
- `php artisan make:workflow <Module> <workflow-name>`
- `php artisan make:filament-resource <ResourceName> --module=<Module>`

After generation, fill implementation details, routes, policies, and tests.

## Done checklist for every change

1. Module contract is preserved (placement, naming, service provider wiring).
2. Tenant isolation and authorization are explicit.
3. AI integration uses SDK contracts/middleware and no hand-rolled provider clients.
4. Specs and tests are updated with the change.
