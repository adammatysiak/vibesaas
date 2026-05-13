# Laravel Extension Package Repo Catalog (Curated)

Purpose: help agents fetch only high-value third-party repos when extending this codebase or creating projects based on it.

Snapshot date: 2026-05-13.

## Baseline packages already present in this repo

Do not treat these as "new package ideas" unless you are upgrading or replacing behavior:

- `laravel/framework`
- `laravel/ai`
- `laravel/fortify`
- `laravel/horizon`
- `laravel/pulse`
- `laravel/reverb`
- `laravel/sanctum`
- `laravel/scout`
- `laravel/socialite`
- `laravel/telescope`
- `laravel/cashier`
- `filament/filament`
- `inertiajs/inertia-laravel`
- `spatie/laravel-permission`
- `spatie/laravel-settings`
- `tightenco/ziggy`

## Agent usage rules

1. Match request to `Primary use-cases`.
2. Pick one `Recommended` package first.
3. Fetch the upstream `Repo` docs before coding.
4. Prefer actively maintained options and avoid legacy alternatives unless required by constraints.

## Curated extension packages

| # | Package | Repo | Primary use-cases | Priority |
| --- | --- | --- | --- | --- |
| 1 | `laravel/passport` | https://github.com/laravel/passport | OAuth2 authorization server | Recommended |
| 2 | `spatie/laravel-activitylog` | https://github.com/spatie/laravel-activitylog | activity and audit trails | Recommended |
| 3 | `owen-it/laravel-auditing` | https://github.com/owen-it/laravel-auditing | model-level compliance auditing | Recommended |
| 4 | `spatie/laravel-backup` | https://github.com/spatie/laravel-backup | scheduled DB/files backups | Recommended |
| 5 | `spatie/laravel-health` | https://github.com/spatie/laravel-health | health checks and uptime probes | Recommended |
| 6 | `spatie/laravel-query-builder` | https://github.com/spatie/laravel-query-builder | API filter/sort/include patterns | Recommended |
| 7 | `spatie/laravel-data` | https://github.com/spatie/laravel-data | typed DTOs and request/response mapping | Recommended |
| 8 | `spatie/laravel-event-sourcing` | https://github.com/spatie/laravel-event-sourcing | event sourcing and projections | Recommended |
| 9 | `spatie/laravel-model-states` | https://github.com/spatie/laravel-model-states | explicit state machines for models | Recommended |
| 10 | `spatie/laravel-webhook-client` | https://github.com/spatie/laravel-webhook-client | webhook ingestion + signature checks | Recommended |
| 11 | `spatie/laravel-webhook-server` | https://github.com/spatie/laravel-webhook-server | outbound webhook dispatch | Recommended |
| 12 | `spatie/laravel-responsecache` | https://github.com/spatie/laravel-responsecache | full-response caching | Recommended |
| 13 | `spatie/laravel-csp` | https://github.com/spatie/laravel-csp | Content Security Policy hardening | Recommended |
| 14 | `spatie/laravel-honeypot` | https://github.com/spatie/laravel-honeypot | anti-spam form protection | Recommended |
| 15 | `spatie/laravel-sitemap` | https://github.com/spatie/laravel-sitemap | sitemap generation for SEO | Recommended |
| 16 | `spatie/laravel-medialibrary` | https://github.com/spatie/laravel-medialibrary | media storage, conversions, responsive images | Recommended |
| 17 | `spatie/laravel-sluggable` | https://github.com/spatie/laravel-sluggable | SEO slugs | Recommended |
| 18 | `spatie/laravel-tags` | https://github.com/spatie/laravel-tags | reusable polymorphic tagging | Recommended |
| 19 | `spatie/laravel-translatable` | https://github.com/spatie/laravel-translatable | JSON-backed content translations | Recommended |
| 20 | `mcamara/laravel-localization` | https://github.com/mcamara/laravel-localization | locale-based route URLs | Recommended |
| 21 | `astrotomic/laravel-translatable` | https://github.com/Astrotomic/laravel-translatable | table-backed translations (alternative) | Optional |
| 22 | `livewire/livewire` | https://github.com/livewire/livewire | reactive server-side UI | Recommended |
| 23 | `livewire/volt` | https://github.com/livewire/volt | compact single-file Livewire components | Recommended |
| 24 | `backpack/crud` | https://github.com/Laravel-Backpack/CRUD | admin CRUD panel scaffolding | Recommended |
| 25 | `orchid/platform` | https://github.com/orchidsoftware/platform | custom admin dashboards/back-office UIs | Optional |
| 26 | `stancl/tenancy` | https://github.com/stancl/tenancy | advanced tenancy architecture | Recommended |
| 27 | `spatie/laravel-multitenancy` | https://github.com/spatie/laravel-multitenancy | lighter tenant context switching | Recommended |
| 28 | `silber/bouncer` | https://github.com/JosephSilber/bouncer | abilities + role authorization model | Recommended |
| 29 | `tymon/jwt-auth` | https://github.com/tymondesigns/jwt-auth | JWT authentication | Recommended |
| 30 | `lab404/laravel-impersonate` | https://github.com/404labfr/laravel-impersonate | admin support impersonation flow | Recommended |
| 31 | `yajra/laravel-datatables-oracle` | https://github.com/yajra/laravel-datatables | server-side DataTables | Recommended |
| 32 | `maatwebsite/excel` | https://github.com/SpartnerNL/Laravel-Excel | Excel/CSV import-export | Recommended |
| 33 | `rap2hpoutre/fast-excel` | https://github.com/rap2hpoutre/fast-excel | high-volume spreadsheet export | Recommended |
| 34 | `barryvdh/laravel-dompdf` | https://github.com/barryvdh/laravel-dompdf | PDF export from Blade/views | Recommended |
| 35 | `intervention/image-laravel` | https://github.com/Intervention/image-laravel | image manipulation pipeline | Recommended |
| 36 | `simplesoftwareio/simple-qrcode` | https://github.com/SimpleSoftwareIO/simple-qrcode | QR code generation | Recommended |
| 37 | `protonemedia/laravel-ffmpeg` | https://github.com/protonemedia/laravel-ffmpeg | video/audio processing | Recommended |
| 38 | `stechstudio/laravel-zipstream` | https://github.com/stechstudio/laravel-zipstream | streaming zip downloads | Recommended |
| 39 | `knuckleswtf/scribe` | https://github.com/knuckleswtf/scribe | API docs from routes + examples | Recommended |
| 40 | `dedoc/scramble` | https://github.com/dedoc/scramble | OpenAPI generation with minimal annotations | Recommended |
| 41 | `darkaonline/l5-swagger` | https://github.com/DarkaOnLine/L5-Swagger | Swagger/OpenAPI UI generation | Optional |
| 42 | `algolia/scout-extended` | https://github.com/algolia/scout-extended | Algolia indexing and search | Recommended |
| 43 | `meilisearch/meilisearch-laravel` | https://github.com/meilisearch/meilisearch-laravel | Meilisearch driver integration | Recommended |
| 44 | `babenkoivan/scout-elasticsearch-driver` | https://github.com/babenkoivan/scout-elasticsearch-driver | Elasticsearch + Scout integration | Optional |
| 45 | `barryvdh/laravel-debugbar` | https://github.com/barryvdh/laravel-debugbar | runtime debug inspection | Recommended |
| 46 | `barryvdh/laravel-ide-helper` | https://github.com/barryvdh/laravel-ide-helper | IDE autocomplete and phpdoc helpers | Recommended |
| 47 | `beyondcode/laravel-query-detector` | https://github.com/beyondcode/laravel-query-detector | N+1 query detection | Recommended |
| 48 | `lorisleiva/laravel-actions` | https://github.com/lorisleiva/laravel-actions | action classes for reusable workflows | Recommended |
| 49 | `nwidart/laravel-modules` | https://github.com/nWidart/laravel-modules | modular structure for large apps | Recommended |
| 50 | `kirschbaum-development/eloquent-power-joins` | https://github.com/kirschbaum-development/eloquent-power-joins | performant relationship joins | Recommended |
| 51 | `staudenmeir/laravel-cte` | https://github.com/staudenmeir/laravel-cte | recursive and non-recursive CTEs | Recommended |
| 52 | `staudenmeir/eloquent-has-many-deep` | https://github.com/staudenmeir/eloquent-has-many-deep | deep relationship traversal | Recommended |
| 53 | `staudenmeir/laravel-adjacency-list` | https://github.com/staudenmeir/laravel-adjacency-list | tree/graph traversal with adjacency lists | Recommended |
| 54 | `kalnoy/nestedset` | https://github.com/lazychaser/laravel-nestedset | nested set tree operations | Recommended |
| 55 | `cviebrock/eloquent-sluggable` | https://github.com/cviebrock/eloquent-sluggable | slug generation alternative | Optional |
| 56 | `dyrynda/laravel-cascade-soft-deletes` | https://github.com/michaeldyrynda/laravel-cascade-soft-deletes | cascading soft delete consistency | Recommended |
| 57 | `akaunting/laravel-money` | https://github.com/akaunting/laravel-money | money formatting and arithmetic | Recommended |
| 58 | `mollie/laravel-mollie` | https://github.com/mollie/laravel-mollie | Mollie payment integration | Recommended |
| 59 | `srmklive/paypal` | https://github.com/srmklive/laravel-paypal | PayPal integration | Recommended |
| 60 | `laravel/cashier-paddle` | https://github.com/laravel/cashier-paddle | Paddle subscriptions billing | Recommended |

