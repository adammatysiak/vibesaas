# AiHub Module Spec

## Scope
- Tenant BYOK credential management (`tenant_ai_credentials`) with encrypted keys.
- Agent/tool registry browsing from `ModuleAgentRegistry`.
- Mutation approval inbox and approve/reject API.
- Assistant chat endpoint powered by `laravel/ai` agents with optional Vercel protocol streaming.
- Conversation browser over `agent_conversations` and `agent_conversation_messages`.

## API
- `GET /api/ai/registry`
- `GET|POST|PATCH|DELETE /api/ai/credentials`
- `GET /api/ai/mutation-approvals`
- `PATCH /api/ai/mutation-approvals/{id}/approve|reject`
- `GET /api/ai/conversations`
- `GET /api/ai/conversations/{conversation}`
- `POST /api/ai/chat`

## RLS Notes
- Tables: `tenant_ai_credentials`, `mutation_approvals`, `ai_agent_runs`
- RLS policies:
  - `tenant_ai_credentials_tenant_isolation`
  - `mutation_approvals_tenant_isolation`
  - `ai_agent_runs_tenant_isolation`
- Migration references:
  - `database/migrations/2026_05_08_000002_create_ai_billing_workflow_tables.php`
  - `database/migrations/2026_05_08_000005_create_search_aihub_tables.php`
  - `database/migrations/2026_05_11_000001_extend_rls_to_all_tenant_tables.php`
