# Billing Module Spec

## Scope
- Subscription plan catalog management.
- Usage meter ingestion and Stripe meter reporting.
- Customer self-service billing portal and subscription lifecycle endpoints.

## Runtime behavior
- Active plans are read from `billing_plans`.
- Usage ingestion writes `usage_events` through `App\Core\Billing\UsageMeter`.
- `billing:report-usage` forwards unreported usage rows to Stripe meter events.
- Subscription endpoint supports checkout for new plans and swap for existing subscriptions.

## Routes
- `GET /api/billing/plans`
- `POST /api/billing/usage-events`
- `POST /api/billing/portal`
- `POST /api/billing/subscriptions`
- `POST /api/billing/subscriptions/cancel`
- `POST /api/billing/subscriptions/resume`
