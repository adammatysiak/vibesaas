# AGENTS.md

Read `.ai/pre-prompt.md` before any code change.

## Required workflow

1. Find the owning module and read `app/Modules/<Name>/docs/spec.md`.
2. Keep changes in that module unless the change is a true shared primitive for `app/Core/`.
3. Use generator commands (`make:module`, `make:module-agent`, `make:module-tool`, `make:workflow`, `make:filament-resource`) before hand-writing scaffolding.
4. For runtime AI, use `laravel/ai` SDK contracts and helpers only:
   - Agents: `Laravel\Ai\Contracts\Agent` + `Promptable`
   - Tools: `Laravel\Ai\Contracts\Tool`
   - Conversations: `RemembersConversations`
5. Never write direct provider HTTP clients.
6. Keep tenant safety and policy coverage explicit (`tenant_id`, authorization, RLS notes).
7. Route usage billing through `App\Core\Billing\UsageMeter`.
8. Update specs/tests and use `Ai::fake(...)` in tests.

Detailed implementation examples and checklists are in `docs/agent-playbook.md`.

For package discovery by use-case, consult `app/Modules/AiHub/docs/laravel-package-repo-catalog.md` before introducing new third-party dependencies.
