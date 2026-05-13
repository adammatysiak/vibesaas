# add-workflow

Create a workflow definition under an owning module and verify trigger/action wiring.

## Steps

1. Run `php artisan make:workflow <Module> <workflow-name>`.
2. Confirm generated file under `app/Modules/<Module>/Workflows/`.
3. Define trigger contract (event/schedule/webhook) and required payload schema.
4. Define conditions and actions in stable order.
5. If workflow runs AI:
   - invoke module agent classes built on `laravel/ai`
   - keep policy checks and token budget/mutation approval middleware in path.
6. Document workflow in module spec and `.ai/specs` module spec.
7. Add tests for:
   - trigger matching
   - condition branching
   - action side effects (including staged mutations when applicable)

## Runbook

- `php artisan automations:run <trigger>`
- `php artisan automations:run --scheduled`
