# SPEC 2026-05-13 Module Automations

## Scope
- Workflow builder and storage for trigger/condition/action definitions.
- Scheduled and event-driven automation execution with tenant scoping.
- Run history, observability, and approval-aware automation operations.

## Tenancy and security contract
- Tenant-scoped records must include `tenant_id` and enforce policy checks at every mutation/read boundary.
- RLS expectations must be documented in migration notes for module-owned tenant tables.
- Cross-module calls must preserve TenantContext and avoid cross-tenant data exposure.

## AI contract
- AI automation actions must invoke module agents/tools that implement laravel/ai contracts and respect approval middleware for mutating tools.

## Delivery checklist
- Keep implementation files inside app/Modules/Automations/ unless a shared primitive in app/Core/ is required.
- Update app/Modules/Automations/docs/spec.md when behavior or API surface changes.
- Add/maintain module unit + feature tests; AI tests must use `Ai::fake(...)`.

## Changelog
- 2026-05-13: Seeded module-level AI harness spec for shipped module.
