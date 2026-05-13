# add-module-agent

Add a module-local AI agent using `laravel/ai` primitives and module guardrails.

## Steps

1. Run `php artisan make:module-agent <Module>/<AgentName> [--structured]`.
2. Ensure file placement: `app/Modules/<Module>/Ai/Agents/<AgentName>.php`.
3. Implement agent contract correctly:
   - Implements `Laravel\Ai\Contracts\Agent`.
   - Uses `Promptable`.
   - Uses `RemembersConversations` when conversational history is required.
4. If tools are needed, reference module tools in `app/Modules/<Module>/Ai/Tools/`.
5. If the agent can trigger writes, ensure mutation approval middleware path is honored.
6. Update module docs:
   - `app/Modules/<Module>/docs/spec.md`
   - matching `.ai/specs/<date>-module-<module>.md`
7. Add tests with SDK fakes (`Ai::fake(...)`) for:
   - prompt construction / structured output
   - tool call authorization/mutation behavior

## Guardrails

- Never call provider REST APIs directly from the agent.
- Keep tenant context explicit and avoid cross-tenant leakage in prompts/tool data.
