# add-filament-resource

Generate a Filament resource inside a module and align it with tenancy/RBAC constraints.

## Steps

1. Run `php artisan make:filament-resource <ResourceName> --module=<Module> [--force]`.
2. Confirm generated files in `app/Modules/<Module>/Filament/Resources/`.
3. Update resource query scoping to tenant-safe defaults.
4. Ensure policy mapping exists under `app/Modules/<Module>/Policies/`.
5. Register/verify module permissions in `Permissions/permissions.php`.
6. Add or update feature tests for:
   - list/create/edit/delete authorization
   - tenant isolation behavior in Filament queries/forms
7. Update module `docs/spec.md` and `.ai/specs` module spec.

## Guardrails

- Resource forms/tables must not expose cross-tenant data.
- Any AI-powered actions in resources must call module agents/tools via `laravel/ai` SDK primitives.
