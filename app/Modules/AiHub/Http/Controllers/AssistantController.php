<?php

namespace App\Modules\AiHub\Http\Controllers;

use App\Core\Ai\BaseTenantAgent;
use App\Core\Ai\Exceptions\PendingApprovalException;
use App\Core\Ai\ModuleAgentRegistry;
use App\Modules\AiHub\Ai\Agents\TenantAssistantAgent;
use App\Modules\AiHub\Models\AiAgentRun;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Ai\Responses\StreamedAgentResponse;

class AssistantController
{
    public function index(ModuleAgentRegistry $registry): Response
    {
        return Inertia::render('AiHub/Assistant', [
            'agents' => $registry->agents(),
            'tools' => $registry->tools(),
        ]);
    }

    public function chat(Request $request, ModuleAgentRegistry $registry): JsonResponse|Responsable
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('aihub.view') || $user->can('aihub.manage'), 403);

        $validated = $request->validate([
            'message' => ['required', 'string'],
            'agent' => ['nullable', 'string'],
            'conversation_id' => ['nullable', 'uuid'],
            'stream' => ['nullable', 'boolean'],
        ]);

        $agent = $this->resolveAgent($validated['agent'] ?? null, $registry);

        if (isset($validated['conversation_id'])) {
            $agent->{'continue'}($validated['conversation_id'], $user);
        } else {
            $agent->forUser($user);
        }

        $run = AiAgentRun::query()->create([
            'agent' => $agent::class,
            'status' => 'running',
            'input' => [
                'message' => $validated['message'],
                'conversation_id' => $validated['conversation_id'] ?? null,
            ],
        ]);

        try {
            if ((bool) ($validated['stream'] ?? false)) {
                return $agent
                    ->stream($validated['message'])
                    ->then(function (StreamedAgentResponse $response) use ($run): void {
                        $run->forceFill([
                                'status' => 'completed',
                                'output' => [
                                    'text' => $response->text,
                                    'usage' => $response->usage->toArray(),
                                    'conversation_id' => $response->conversationId,
                                    'invocation_id' => $response->invocationId,
                                ],
                        ])->save();
                    })
                    ->usingVercelDataProtocol();
            }

            $response = $agent->prompt($validated['message']);

            $run->forceFill([
                'status' => 'completed',
                'output' => [
                    'text' => $response->text,
                    'usage' => $response->usage->toArray(),
                    'conversation_id' => $response->conversationId,
                    'invocation_id' => $response->invocationId,
                ],
            ])->save();

            return response()->json([
                'reply' => $response->text,
                'agent' => $agent::class,
                'conversation_id' => $response->conversationId,
                'usage' => $response->usage->toArray(),
                'invocation_id' => $response->invocationId,
            ]);
        } catch (PendingApprovalException $exception) {
            $run->forceFill([
                'status' => 'pending_approval',
                'output' => ['approval_id' => $exception->approvalId],
            ])->save();

            return response()->json([
                'status' => 'pending_approval',
                'approval_id' => $exception->approvalId,
            ], 202);
        }
    }

    private function resolveAgent(?string $requested, ModuleAgentRegistry $registry): BaseTenantAgent
    {
        $available = collect($registry->agents())->values();
        $class = $requested ?: TenantAssistantAgent::class;

        if ($class !== TenantAssistantAgent::class && ! $available->contains($class)) {
            abort(422, 'Requested agent is not registered for this tenant.');
        }

        abort_unless(class_exists($class), 422, 'Requested agent class does not exist.');

        $agent = app($class);

        abort_unless($agent instanceof BaseTenantAgent, 422, 'Requested agent must extend App\\Core\\Ai\\BaseTenantAgent.');

        return $agent;
    }
}
