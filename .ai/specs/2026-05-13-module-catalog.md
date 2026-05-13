# SPEC 2026-05-13 Module Catalog

## Scope
- Product, variant, and pricing catalog management behavior.
- Catalog publication/channel semantics for downstream commerce modules.
- Catalog APIs/resources consumed by OMS and portal views.

## Tenancy and security contract
- Tenant-scoped records must include `tenant_id` and enforce policy checks at every mutation/read boundary.
- RLS expectations must be documented in migration notes for module-owned tenant tables.
- Cross-module calls must preserve TenantContext and avoid cross-tenant data exposure.

## Delivery checklist
- Keep implementation files inside app/Modules/Catalog/ unless a shared primitive in app/Core/ is required.
- Update app/Modules/Catalog/docs/spec.md when behavior or API surface changes.
- Add/maintain module unit + feature tests; AI tests must use `Ai::fake(...)`.

## Changelog
- 2026-05-13: Seeded module-level AI harness spec for shipped module.
