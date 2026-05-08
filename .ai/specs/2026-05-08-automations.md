# SPEC 2026-05-08 Automations

Automations are tenant-scoped workflow records that trigger Laravel AI SDK agents or workflow actions.

## Defaults
- Ticket triage
- Reply drafter
- Thread summarizer
- Deal tagger
- Order anomaly detector
- Weekly digest

Use `php artisan automations:seed` to seed defaults and `php artisan automations:run {trigger?}` to run enabled workflows.

## Changelog
- 2026-05-08: Seeded from implementation.
