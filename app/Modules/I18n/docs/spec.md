# I18n Module Spec

## Scope

I18n delivers tenant-aware locale resolution and AI-assisted translation review for the shipped locales:

- `en`, `es`, `fr`, `de`, `pl`

## Locale resolution

Locale priority is:

1. `?locale=` request query parameter
2. authenticated user `users.locale`
3. tenant default `tenants.default_locale`
4. platform default `config('vibesaas.default_locale')`

`ResolveTenant` applies the resolved locale to each request (`app()->setLocale(...)`).

## API surface

Authenticated endpoints under `/api/i18n`:

- `GET /context` - returns available locales plus current resolved/user/tenant locale
- `PATCH /me/locale` - updates user locale override
- `PATCH /tenant/locale` - updates tenant default locale (`i18n.manage`)
- `GET /translation-reviews` - paginated review queue
- `POST /translation-reviews` - drafts AI translations for missing keys
- `PATCH /translation-reviews/{review}/approve` - approves and publishes translations to lang files

## AI translation review flow

- Agent class: `App\Modules\I18n\Ai\Agents\TranslationAgent`
- Contract: `Laravel\Ai\Contracts\Agent` via `BaseTenantAgent`
- Queue model: `i18n_translation_reviews` with tenant scope and RLS policy
- Approval publish target: `config('vibesaas.lang_path', base_path('lang'))/{locale}/app.php`

## Tenant safety + RLS

- `TranslationReview` uses `BelongsToTenant` and implicit `tenant_id` scoping.
- Migration `2026_05_13_000001_create_i18n_translation_reviews_table.php` enforces tenant RLS policy.
