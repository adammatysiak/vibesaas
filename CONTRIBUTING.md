# Contributing to vibesaas

Thanks for contributing.

## Branching model

- `main`: stable releases only.
- `develop`: integration branch for upcoming releases.
- `feat/*`: feature branches (for example `feat/crm-pipeline-probability`).
- `fix/*`: bugfix branches (for example `fix/tenant-switch-race`).
- `docs/*`: documentation-only changes.

## Workflow

1. Branch from `develop`.
2. For fast local onboarding, run `docs/install-2min.md`.
3. If your change is substantial, create or update a dated spec in `.ai/specs/`.
4. Implement changes in the owning module (or `app/Core/` only for true shared primitives).
5. Add or update tests.
6. Open a PR targeting `develop`.

For implementation conventions, use:

- `docs/developer-handbook.md`
- `docs/agent-playbook.md`

## Spec-first PR checklist

- [ ] Change is scoped to the owning module and follows `.ai/pre-prompt.md`.
- [ ] Spec is added or updated (`.ai/specs/` and/or `app/Modules/<Name>/docs/spec.md`).
- [ ] Tenant safety is explicit (`tenant_id`, policies, RLS notes where relevant).
- [ ] Runtime AI uses `laravel/ai` SDK contracts only (`Agent`, `Tool`, `Promptable`, `RemembersConversations`).
- [ ] Usage billing flows through `App\Core\Billing\UsageMeter` where applicable.
- [ ] Tests cover the change and fake AI calls with `Ai::fake(...)`.
- [ ] Docs are updated (`README.md`, `docs/`, `CHANGELOG.md`) when behavior changes.

## Commit and release notes

- Use clear, scoped commit messages.
- Add a concise changelog entry in `CHANGELOG.md` under `Unreleased`.

## Code of conduct

Be respectful, collaborative, and explicit about assumptions and tradeoffs in review discussions.
