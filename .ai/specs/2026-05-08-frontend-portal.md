# SPEC 2026-05-08 Frontend Portal

The customer portal uses Inertia + React + shadcn-style primitives. Shared portal layout lives at `resources/js/Layouts/PortalLayout.tsx`.

## Surfaces
- `/portal`: dashboard
- `/billing`: billing portal
- `/helpdesk`: support portal
- `/onboarding`: tenant onboarding
- `/profile`: profile and preferences
- `/security/2fa`: Fortify 2FA UX hooks

Module React components are auto-discovered through a Vite glob over `app/Modules/**/Frontend/**/*.tsx`.

## Changelog
- 2026-05-08: Seeded from implementation.
