# SPEC 2026-05-13 Module Notifications

## Scope
- Channel routing rules for mail, database, SMS, Slack, and webhook.
- Notification template and dispatch contracts across modules.
- Delivery tracking and retry/observability expectations.

## Tenancy and security contract
- Tenant-scoped records must include `tenant_id` and enforce policy checks at every mutation/read boundary.
- RLS expectations must be documented in migration notes for module-owned tenant tables.
- Cross-module calls must preserve TenantContext and avoid cross-tenant data exposure.

## AI contract
- Any AI-generated notification content must flow through module agents/tools, not raw provider API calls.

## Delivery checklist
- Keep implementation files inside app/Modules/Notifications/ unless a shared primitive in app/Core/ is required.
- Update app/Modules/Notifications/docs/spec.md when behavior or API surface changes.
- Add/maintain module unit + feature tests; AI tests must use `Ai::fake(...)`.

## Changelog
- 2026-05-13: Seeded module-level AI harness spec for shipped module.
