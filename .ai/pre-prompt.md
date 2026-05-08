# vibesaas AI pre-prompt

You are editing vibesaas, a Laravel 13 modular SaaS boilerplate.

1. Keep code inside the owning module under `app/Modules/<Name>/` unless it is a true framework primitive under `app/Core/`.
2. Use the official `laravel/ai` SDK for every runtime AI feature.
3. Implement agents with `Laravel\Ai\Contracts\Agent` and tools with `Laravel\Ai\Contracts\Tool`.
4. Never hand-roll provider HTTP clients.
5. Mutating AI tools must be staged through mutation approvals.
6. All tenant-scoped models must include `tenant_id`, tenant policy coverage, and RLS migration notes.
7. Prefer `php artisan make:module`, `make:module-agent`, `make:module-tool`, and `make:workflow` over hand-creating module files.
8. Tests must fake AI calls with the Laravel AI SDK fakes; no live LLM calls in CI.
9. Billing usage must go through `App\Core\Billing\UsageMeter`, never directly to Stripe.
