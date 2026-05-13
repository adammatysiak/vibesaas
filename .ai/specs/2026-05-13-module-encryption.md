# SPEC 2026-05-13 Module Encryption

## Scope
- Field-level encryption key usage patterns for tenant data.
- Deterministic hash support for searchable encrypted attributes.
- Operator controls for encryption configuration and rotation workflows.

## Tenancy and security contract
- Tenant-scoped records must include `tenant_id` and enforce policy checks at every mutation/read boundary.
- RLS expectations must be documented in migration notes for module-owned tenant tables.
- Cross-module calls must preserve TenantContext and avoid cross-tenant data exposure.

## Delivery checklist
- Keep implementation files inside app/Modules/Encryption/ unless a shared primitive in app/Core/ is required.
- Update app/Modules/Encryption/docs/spec.md when behavior or API surface changes.
- Add/maintain module unit + feature tests; AI tests must use `Ai::fake(...)`.

## Changelog
- 2026-05-13: Seeded module-level AI harness spec for shipped module.
