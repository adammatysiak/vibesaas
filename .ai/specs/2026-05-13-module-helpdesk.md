# SPEC 2026-05-13 Module Helpdesk

## Scope
- Ticket, thread, assignment, and SLA domain behavior.
- Operator workflows for triage, response, and escalation.
- Portal-facing support interactions with tenant-safe visibility.

## Tenancy and security contract
- Tenant-scoped records must include `tenant_id` and enforce policy checks at every mutation/read boundary.
- RLS expectations must be documented in migration notes for module-owned tenant tables.
- Cross-module calls must preserve TenantContext and avoid cross-tenant data exposure.

## AI contract
- AI triage and reply drafting agents/tools live under this module and must use SDK fakes in tests.

## Delivery checklist
- Keep implementation files inside app/Modules/Helpdesk/ unless a shared primitive in app/Core/ is required.
- Update app/Modules/Helpdesk/docs/spec.md when behavior or API surface changes.
- Add/maintain module unit + feature tests; AI tests must use `Ai::fake(...)`.

## Changelog
- 2026-05-13: Seeded module-level AI harness spec for shipped module.
