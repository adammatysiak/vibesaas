# Directory Module Spec

## Scope
- Tenant and organization directory records.
- Tenant invitations with acceptance flow.
- Multi-tenant membership + active tenant switching.

## Runtime behavior
- Memberships are stored in `tenant_user` with optional role metadata.
- Invitation creation is tenant-scoped and returns a one-time token with expiry.
- Invitation acceptance validates email ownership, links membership, and updates the current active tenant.
- Tenant switching requires membership (or elevated permission) and updates both session + active tenant id.

## Routes
- `GET /api/directory/tenants`
- `POST /api/directory/tenants/{tenant}/switch`
- `POST /api/directory/invitations`
- `POST /api/directory/invitations/{token}/accept`
