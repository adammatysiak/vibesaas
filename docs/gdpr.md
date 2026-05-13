# GDPR

Compliance flows are implemented in the `Compliance` module and `app/Core/Compliance`.

## Commands

- `php artisan compliance:export {userId}`
  - builds user export bundles (JSON and CSV payloads, optional ZIP).
- `php artisan compliance:forget {userId}`
  - anonymizes user PII while preserving referential integrity.

## API capabilities

- Consent capture (`/api/compliance/consents`)
- Tenant residency updates (`/api/compliance/tenant/residency`)
- On-demand export/forget endpoints
- Audit integrity checks

## Data handling model

- `tenant_id` and policy checks protect tenant boundaries.
- Export includes agent conversation data when present.
- Forget flow cascades through core and module records.
- Audit retention defaults to 365 days through prunable model policy.

## Notes

- `data_residency` is currently an informational tenant tag.
- Region pinning can build on top of the same metadata later.
