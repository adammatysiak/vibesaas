# add-module-tool

Add a module-local AI tool with explicit authorization, tenancy, and mutation safety.

## Steps

1. Run `php artisan make:module-tool <Module>/<ToolName>`.
2. Ensure file placement: `app/Modules/<Module>/Ai/Tools/<ToolName>.php`.
3. Implement tool contract:
   - Implements `Laravel\Ai\Contracts\Tool`.
   - Declares clear input schema and deterministic output shape.
4. Wire business logic through module services/repositories, not inline SQL.
5. For mutating tools:
   - mark as mutating in tool metadata
   - route writes through mutation approval flow, not direct immediate writes.
6. Ensure policy checks and tenant-scoped queries are explicit.
7. Update module spec files and add tests for:
   - authorization denied/allowed
   - tenant isolation
   - mutation staging behavior

## Guardrails

- No direct provider API calls.
- No bypass around module policies or approval middleware.
