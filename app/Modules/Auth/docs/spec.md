# Auth Module Spec

## Scope
- Fortify + Sanctum core authentication entry points.
- Magic-link issue/consume flow scoped by tenant.
- Social login entry/callback adapters via Socialite.
- SAML metadata hook endpoint for external IdP bootstrap.

## Runtime behavior
- Magic-link tokens are stored in `magic_login_tokens` with `tenant_id` and expiry.
- Consuming a valid token signs in an existing user (or creates one) and links membership to the current tenant.
- Social callbacks require provider config in `config/services.php` and sign users in to the resolved tenant context.

## Routes
- `POST /api/auth/magic-link`
- `GET /auth/magic-link/{token}`
- `GET /auth/social/{provider}/redirect`
- `GET /auth/social/{provider}/callback`
- `GET /auth/saml/metadata`
