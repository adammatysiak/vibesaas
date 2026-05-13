# Billing meters

Billing combines subscription plans with usage-based meter events.

## Commands

- `php artisan billing:sync`
  - seeds default plans and meter definitions.
- `php artisan billing:report-usage`
  - forwards unreported `usage_events` rows to Stripe meter APIs.

## Usage event pipeline

1. Application code emits usage through `App\Core\Billing\UsageMeter`.
2. Rows are stored in `usage_events` (tenant-scoped).
3. Reporter command sends events to Stripe and marks rows as reported.

## Built-in meter keys

- `ai.tokens.input`
- `ai.tokens.output`
- `ai.tokens.platform-fallback`
- `api.requests`

## Module usage extension

Any module can emit domain meters via:

```php
app(\App\Core\Billing\UsageMeter::class)->record('crm.contacts.imported', 25);
```

This keeps metering centralized and tenant-safe.
