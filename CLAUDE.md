# CLAUDE.md

Read `.ai/pre-prompt.md` first and treat it as the canonical contract.

## Short rules

1. Keep code in the owning module (`app/Modules/<Name>/`) unless the work is truly cross-module (`app/Core/`).
2. Prefer generator commands over manual scaffolding.
3. Runtime AI must use `laravel/ai` SDK primitives only:
   - `Laravel\Ai\Contracts\Agent` (+ `Promptable`)
   - `Laravel\Ai\Contracts\Tool`
   - `RemembersConversations` for conversation persistence
4. No hand-rolled LLM/provider HTTP clients.
5. Mutating tools go through mutation approvals.
6. Tenant-scoped changes must include `tenant_id`, policy coverage, and RLS notes.
7. Usage billing goes through `App\Core\Billing\UsageMeter`.
8. Tests use SDK fakes (`Ai::fake(...)`), never live LLM calls in CI.
