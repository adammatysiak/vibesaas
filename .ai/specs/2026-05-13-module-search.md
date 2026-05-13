# SPEC 2026-05-13 Module Search

## Scope
- Scout and Meilisearch integration points for indexed modules.
- Tenant-aware indexing and query filtering requirements.
- Search adapters for JSONB custom fields and module resources.

## Tenancy and security contract
- Tenant-scoped records must include `tenant_id` and enforce policy checks at every mutation/read boundary.
- RLS expectations must be documented in migration notes for module-owned tenant tables.
- Cross-module calls must preserve TenantContext and avoid cross-tenant data exposure.

## Delivery checklist
- Keep implementation files inside app/Modules/Search/ unless a shared primitive in app/Core/ is required.
- Update app/Modules/Search/docs/spec.md when behavior or API surface changes.
- Add/maintain module unit + feature tests; AI tests must use `Ai::fake(...)`.

## Changelog
- 2026-05-13: Seeded module-level AI harness spec for shipped module.
