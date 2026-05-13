# SPEC 2026-05-13 Module Auth

## Scope
- Fortify and Sanctum login/session flows for portal and API.
- Social login providers, magic link flows, and account recovery.
- Two-factor authentication and security hardening flows.

## Tenancy and security contract
- Tenant-scoped records must include `tenant_id` and enforce policy checks at every mutation/read boundary.
- RLS expectations must be documented in migration notes for module-owned tenant tables.
- Cross-module calls must preserve TenantContext and avoid cross-tenant data exposure.

## Delivery checklist
- Keep implementation files inside app/Modules/Auth/ unless a shared primitive in app/Core/ is required.
- Update app/Modules/Auth/docs/spec.md when behavior or API surface changes.
- Add/maintain module unit + feature tests; AI tests must use `Ai::fake(...)`.

## Changelog
- 2026-05-13: Seeded module-level AI harness spec for shipped module.
