# SPEC 2026-05-13 Module Crm

## Scope
- Contacts, companies, deals, and pipeline domain behavior.
- Timeline/activity capture and deal progression workflows.
- CRM APIs and admin resources for sales operations.

## Tenancy and security contract
- Tenant-scoped records must include `tenant_id` and enforce policy checks at every mutation/read boundary.
- RLS expectations must be documented in migration notes for module-owned tenant tables.
- Cross-module calls must preserve TenantContext and avoid cross-tenant data exposure.

## AI contract
- CRM AI helpers (summarization/tagging/coaching) must be implemented as module agents/tools via laravel/ai.

## Delivery checklist
- Keep implementation files inside app/Modules/Crm/ unless a shared primitive in app/Core/ is required.
- Update app/Modules/Crm/docs/spec.md when behavior or API surface changes.
- Add/maintain module unit + feature tests; AI tests must use `Ai::fake(...)`.

## Changelog
- 2026-05-13: Seeded module-level AI harness spec for shipped module.
