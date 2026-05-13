# Compliance Module Spec

## Scope

Compliance covers GDPR export/forget flows, consent logging, tenant data residency settings, and audit-log controls.

## API surface

Authenticated endpoints under `/api/compliance`:

- `POST /consents` - records cookie/privacy consent decisions
- `PATCH /tenant/residency` - updates `tenants.data_residency`
- `GET /audit/integrity` - verifies hash-chain integrity for current tenant activity logs
- `POST /audit/prune` - prunes logs older than retention window
- `GET /exports/{user}` - GDPR data export payload for authorized actor
- `POST /forget/{user}` - right-to-be-forgotten anonymization for authorized actor

## GDPR data handling

- Export service: `App\Core\Compliance\GdprExporter`
- Forget service: `App\Core\Compliance\GdprEraser`
- CLI export command `compliance:export` writes ZIP bundles (`bundle.json` + CSV files)

## Consent + retention

- `ConsentLog` (`consent_logs`) stores consent category, decision, metadata, and timestamp.
- `ActivityLog` uses `MassPrunable` with default retention from `config('vibesaas.audit_retention_days', 365)`.

## Tamper-evident audit option

- Hash-chain verification remains available through `ActivityLogger::verify(...)`.
- Chain behavior is configurable via `config('vibesaas.audit_hash_chain_enabled')`.

## Tenant safety + RLS

- `ConsentLog` and `ActivityLog` are tenant-scoped with explicit policy coverage.
- `consent_logs` migration defines PostgreSQL RLS policy `consent_logs_tenant_isolation`.
