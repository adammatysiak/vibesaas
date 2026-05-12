# Search Module Spec

## Scope
- Tenant-scoped embedded document index (`embedded_documents`).
- Search indexing service with custom-field enrichment hooks.
- Optional embeddings generation for RAG retrieval.
- Search API + Filament browser for indexed documents.

## API
- `GET /api/search/documents`
- `POST /api/search/documents/index`

## RLS Notes
- Table: `embedded_documents`
- RLS policy: `embedded_documents_tenant_isolation`
- Migration references:
  - `database/migrations/2026_05_08_000005_create_search_aihub_tables.php`
  - `database/migrations/2026_05_11_000001_extend_rls_to_all_tenant_tables.php`
