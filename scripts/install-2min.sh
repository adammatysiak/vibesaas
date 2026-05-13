#!/usr/bin/env bash

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

SKIP_FRONTEND=0

for arg in "$@"; do
  case "$arg" in
    --skip-frontend)
      SKIP_FRONTEND=1
      ;;
    *)
      echo "Unknown option: $arg"
      echo "Usage: bash scripts/install-2min.sh [--skip-frontend]"
      exit 1
      ;;
  esac
done

need_cmd() {
  local cmd="$1"

  if ! command -v "$cmd" >/dev/null 2>&1; then
    echo "Missing required command: $cmd"
    exit 1
  fi
}

run() {
  echo "-> $*"
  "$@"
}

need_cmd php
need_cmd composer

if [ "$SKIP_FRONTEND" -eq 0 ]; then
  need_cmd node
  need_cmd npm
fi

if [ ! -f .env ]; then
  run cp .env.example .env
fi

if [ ! -f database/database.sqlite ]; then
  run touch database/database.sqlite
fi

if ! composer install --no-interaction --prefer-dist --optimize-autoloader; then
  echo "composer install failed. Retrying with Windows-friendly extension ignores."
  run composer install --no-interaction --prefer-dist --optimize-autoloader \
    --ignore-platform-req=ext-pcntl \
    --ignore-platform-req=ext-posix \
    --ignore-platform-req=ext-intl
fi

if [ "$SKIP_FRONTEND" -eq 0 ]; then
  if [ -f package-lock.json ]; then
    run npm ci --no-audit --silent
  else
    run npm install --no-audit --silent
  fi
fi

run php artisan key:generate --force
run php artisan saas:install
run php artisan storage:link --force

cat <<'EOF'

Quick install complete.

Run the app:
1) php artisan serve
2) npm run dev

Demo login:
- Email: admin@example.com
- Password: admin1234
- Tenant URL: http://acme.localhost

EOF
