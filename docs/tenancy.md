# Tenancy and RLS

vibesaas uses single-database, tenant-scoped multi-tenancy.

## Tenant context resolution

- `ResolveTenant` middleware resolves tenant from subdomain/session context.
- `TenantContext` stores current tenant for the request lifecycle.
- Queue jobs can rebind tenant context for async execution.

## Application-level safety

- Tenant models use `BelongsToTenant`.
- On create, `tenant_id` is auto-filled from `TenantContext`.
- A global scope applies `where tenant_id = currentTenant`.
- Tests under `tenant-isolation` assert cross-tenant access is blocked.

## Database-level safety

- `RlsBootstrapper` sets Postgres session GUC `app.current_tenant`.
- Migrations enable RLS and create `tenant_isolation` policies on tenant tables.
- RLS notes are kept explicit in migration comments where coverage expands.

## Operational guidance

- Keep `tenant_id` explicit on tenant-scoped rows.
- Avoid bypassing scopes unless explicitly required for admin/system flows.
- Use module policies alongside tenant checks for authorization depth.
