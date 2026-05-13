# add-module

Create a new module using the canonical module skeleton and wire it into specs/tests.

## Steps

1. Run `php artisan make:module <Name>`.
2. Confirm generated files exist under `app/Modules/<Name>/`:
   - `module.json`, `Manifest.php`, `ModuleServiceProvider.php`
   - `Http/Routes/{api,web,portal}.php`
   - `Models/`, `Policies/`, `Filament/`, `Frontend/`, `Tests/`, `docs/spec.md`
3. Update module metadata:
   - Fill `module.json` id/version/dependencies/capabilities.
   - Fill `Manifest.php` metadata and registration hooks.
4. Register module permissions in `Permissions/permissions.php` and run `php artisan rbac:sync` if needed.
5. Add/update `.ai/specs/<date>-module-<name>.md` with module scope and constraints.
6. Add at least one module feature test and one unit test scaffold.
7. Validate:
   - `php artisan module:cache --clear`
   - `php artisan test --filter=<ModuleName>`

## Guardrails

- Keep module code inside its module boundary.
- Tenant-scoped entities must include `tenant_id` and policy coverage.
- Do not bypass the `laravel/ai` SDK for runtime AI.
