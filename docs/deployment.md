# Deployment

## Supported deployment paths

- Local development: `docker-compose.yml`
- Production-style compose: `docker-compose.prod.yml`
- Railway: `railway.json`
- Generic VPS: `scripts/deploy-vps.sh`

## Prerequisites

- PHP 8.3+
- PostgreSQL 16 (with `pgvector` where embeddings are needed)
- Redis 7
- Node.js 22+ for frontend build
- Linux queue worker runtime for Horizon (`pcntl`, `posix`)

## Standard production flow

1. Provision infra and set environment secrets.
2. Build application image and frontend assets.
3. Run `php artisan migrate --force`.
4. Cache config/routes/views.
5. Run Horizon workers and web runtime.

## Notes for `docker-compose.prod.yml`

- Nginx + PHP-FPM split runtime.
- Shared persistent `storage` volume.
- Redis and Postgres services included.

## Railway

- `railway.json` uses Dockerfile deployment.
- Default start command runs migrations before `php-fpm`.

## VPS helper script

`scripts/deploy-vps.sh` performs:

- Composer install (production mode)
- `npm ci` + frontend build
- migrations and Laravel caches
- production compose startup
