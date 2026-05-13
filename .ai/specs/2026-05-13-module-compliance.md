# SPEC 2026-05-13 Module Compliance

## Scope
- GDPR export orchestration and artifact generation expectations.
- Right-to-be-forgotten anonymization flows preserving referential integrity.
- Consent tracking and retention policy enforcement contracts.

## Tenancy and security contract
- Tenant-scoped records must include `tenant_id` and enforce policy checks at every mutation/read boundary.
- RLS expectations must be documented in migration notes for module-owned tenant tables.
- Cross-module calls must preserve TenantContext and avoid cross-tenant data exposure.

## Delivery checklist
- Keep implementation files inside app/Modules/Compliance/ unless a shared primitive in app/Core/ is required.
- Update app/Modules/Compliance/docs/spec.md when behavior or API surface changes.
- Add/maintain module unit + feature tests; AI tests must use `Ai::fake(...)`.

## Changelog
- 2026-05-13: Seeded module-level AI harness spec for shipped module.
