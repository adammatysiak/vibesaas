# RBAC

vibesaas combines Spatie permissions with tenant-aware feature gating.

## Building blocks

- Roles + permissions use `spatie/laravel-permission`.
- `FeatureGate` adds tenant feature-flag checks on top of permission checks.
- Module policies enforce record-level checks in API/admin paths.

## How checks are applied

- Filament resources depend on policies and permissions.
- API routes call `can(...)`/policy methods.
- AI tool execution is guarded by middleware (`AuthorizeTool`) so agents follow the same policy path as users.

## Permission registration

- Module permissions are declared in `app/Modules/<Module>/Permissions/permissions.php`.
- Permission sync command (`rbac:sync`) loads and registers module permissions.

## Super-admin behavior

- `FeatureGate` has explicit bypass behavior for super-admin role assignment.
- Normal tenant users still require module-level permissions and feature enablement.
