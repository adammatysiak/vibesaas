# Demo Deployment and Walkthrough

This guide is the canonical path for demoing vibesaas in a repeatable way.

## 1. Demo bootstrap

```bash
php artisan saas:install
php artisan demo:seed
php artisan billing:sync
php artisan automations:seed
```

Demo account:

- tenant: `acme.localhost`
- user: `admin@example.com`
- password: `admin1234`

## 2. Demo deploy options

- Local Docker Compose: `docker compose up -d --build`
- Railway template: use `railway.json` in repo root
- VPS script: run `scripts/deploy-vps.sh`

## 3. Screenshot gallery checklist

Capture and commit screenshots under `docs/screenshots/` using these filenames:

1. `01-marketing-home.png` - marketing landing page.
2. `02-admin-dashboard.png` - Filament admin dashboard.
3. `03-tenant-directory.png` - tenant and organization management.
4. `04-billing-meters.png` - billing plan and usage meter view.
5. `05-aihub-assistant.png` - AiHub registry or assistant interface.
6. `06-automations.png` - automation workflows and run history.
7. `07-portal-dashboard.png` - customer portal dashboard.

## 4. Two-minute tutorial video script

Target length: 2:00.

1. 0:00-0:20 - open marketing page, explain stack and tenancy model.
2. 0:20-0:45 - log into admin panel and show module-based navigation.
3. 0:45-1:10 - show tenant directory and billing meters.
4. 1:10-1:35 - show AiHub assistant/registry and mutation approval flow.
5. 1:35-1:50 - show automations list and a seeded AI automation.
6. 1:50-2:00 - switch to portal and close with deployment options.

Recorded walkthrough artifact:

- `docs/video/vibesaas-2min-walkthrough.gif`

## 5. Publish artifacts

- Upload screenshots to the repository in `docs/screenshots/`.
- Add video link to release notes and README once published.
