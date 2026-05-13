# 2-Minute Install

This is the fastest developer setup path for `vibesaas`.

It uses SQLite and seeded demo data, so you can start coding immediately without waiting on full infrastructure.

## 1) Run one command

macOS / Linux:

```bash
bash scripts/install-2min.sh
```

Windows (PowerShell):

```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\install-2min.ps1
```

Backend-only quick install (skip frontend deps):

```bash
bash scripts/install-2min.sh --skip-frontend
```

```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\install-2min.ps1 -SkipFrontend
```

## 2) Start the app

```bash
php artisan serve
npm run dev
```

Demo login:

- `admin@example.com`
- `admin1234`
- tenant: `http://acme.localhost`

## What this installs

- Copies `.env` from `.env.example` (if missing)
- Creates `database/database.sqlite` (if missing)
- Installs Composer dependencies (with a Windows extension fallback)
- Installs Node dependencies (`npm ci` when lockfile exists)
- Runs `php artisan key:generate`
- Runs `php artisan saas:install` (migrations + demo data)
- Runs `php artisan storage:link --force`

## When to use full infrastructure

Use full services (Postgres, Redis, Meilisearch, Mailpit, Ollama) when working on production-like behavior:

```bash
docker compose up -d postgres redis meilisearch mailpit ollama
```

Then update `.env` from SQLite to Postgres/Redis settings as needed for your feature.
