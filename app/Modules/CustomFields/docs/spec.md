# CustomFields Module Spec

## Scope
- Tenant-scoped custom field definitions per entity (stored in `custom_field_definitions.data` JSON).
- Runtime validation through `CustomFieldManager`.
- Indexed-field extraction for downstream search indexing.
- Admin CRUD via Filament `CustomFieldDefinitionResource`.

## API
- `GET /api/custom-fields/definitions`
- `POST /api/custom-fields/definitions`
- `POST /api/custom-fields/validate`

## RLS Notes
- Table: `custom_field_definitions`
- RLS policy: `custom_field_definitions_tenant_isolation`
- Migration references:
  - `database/migrations/2026_05_08_000003_create_business_tables.php`
  - `database/migrations/2026_05_11_000001_extend_rls_to_all_tenant_tables.php`
