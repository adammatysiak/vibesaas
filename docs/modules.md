# Modules

vibesaas ships modules in `app/Modules/<Name>/`. Each module owns its models, routes, policies, Filament resources, frontend components, and tests.

## Platform modules

- `Auth`: Fortify/Sanctum auth flows, magic links, Socialite, SAML hook.
- `Directory`: tenants, organizations, invitations, tenant switching.
- `Billing`: plans, subscriptions, meter ingestion, Stripe reporting.
- `Rbac`: role/permission and feature toggles.
- `Encryption`: encrypted attributes and deterministic hashes.
- `I18n`: locale preferences and translation review workflow.
- `Compliance`: consent log, export/forget endpoints, residency settings.
- `AiHub`: tenant AI credentials, registry browser, conversation browser, approvals.
- `Automations`: workflow CRUD, schedules, run history/dashboard.
- `Webhooks`: inbound/outbound webhook records and operations.
- `Search`: embedded document indexing and retrieval.
- `CustomFields`: tenant-scoped custom field definitions + validation.

## Business modules

- `Crm`: contacts, companies, deals, activities.
- `Catalog`: products, channels, variants, prices.
- `Oms`: orders, payments, refunds.
- `Inventory`: warehouses, movements, stocks.
- `Shipping`: shipment model/services and carrier adapters.
- `Helpdesk`: tickets and SLA records.
- `Notifications`: tenant notification routes and channel rules.

## Module contract

Each module follows a fixed shape (scaffolded by `make:module`), including:

- `module.json`
- `Manifest.php`
- `ModuleServiceProvider.php`
- `Http/Routes/{api,web,portal}.php`
- `Permissions/permissions.php`
- `Ai/Agents` and `Ai/Tools`
- `Filament/Resources`
- `docs/spec.md`
- `Tests/`

This structure keeps AI-generated and human-written code predictable and reviewable.
