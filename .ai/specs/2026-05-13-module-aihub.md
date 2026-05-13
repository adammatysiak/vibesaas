# SPEC 2026-05-13 Module AiHub

## Scope
- Tenant BYOK credential management with encrypted-at-rest secrets.
- Agent and tool registry browsing for module-provided AI capabilities.
- Mutation approval inbox and conversation browsing for AI operations.

## Tenancy and security contract
- Tenant-scoped records must include `tenant_id` and enforce policy checks at every mutation/read boundary.
- RLS expectations must be documented in migration notes for module-owned tenant tables.
- Cross-module calls must preserve TenantContext and avoid cross-tenant data exposure.

## AI contract
- Runtime AI surfaces must use laravel/ai SDK primitives. Do not add provider-specific HTTP clients or direct model REST calls.

## Delivery checklist
- Keep implementation files inside app/Modules/AiHub/ unless a shared primitive in app/Core/ is required.
- Update app/Modules/AiHub/docs/spec.md when behavior or API surface changes.
- Add/maintain module unit + feature tests; AI tests must use `Ai::fake(...)`.

## Changelog
- 2026-05-13: Seeded module-level AI harness spec for shipped module.
