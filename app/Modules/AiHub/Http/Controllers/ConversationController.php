<?php

namespace App\Modules\AiHub\Http\Controllers;

use App\Core\Tenancy\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConversationController
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('aihub.view') || $user->can('aihub.manage'), 403);

        $payload = $request->validate([
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = DB::table('agent_conversations')->orderByDesc('updated_at');

        if ($tenantId = app(TenantContext::class)->id()) {
            $query->where('tenant_id', $tenantId);
        }

        $conversations = $query->limit((int) ($payload['limit'] ?? 30))->get();

        return response()->json([
            'data' => $conversations->map(fn ($conversation): array => [
                'id' => $conversation->id,
                'tenant_id' => $conversation->tenant_id,
                'user_id' => $conversation->user_id,
                'title' => $conversation->title,
                'updated_at' => $conversation->updated_at,
                'created_at' => $conversation->created_at,
            ]),
        ]);
    }

    public function show(Request $request, string $conversation): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('aihub.view') || $user->can('aihub.manage'), 403);

        $row = DB::table('agent_conversations')
            ->where('id', $conversation)
            ->when(app(TenantContext::class)->id(), fn ($query, $tenantId) => $query->where('tenant_id', $tenantId))
            ->first();

        abort_if($row === null, 404);

        $messages = DB::table('agent_conversation_messages')
            ->where('conversation_id', $conversation)
            ->orderBy('id')
            ->get([
                'id',
                'conversation_id',
                'tenant_id',
                'user_id',
                'agent',
                'role',
                'content',
                'attachments',
                'tool_calls',
                'tool_results',
                'usage',
                'meta',
                'created_at',
            ]);

        return response()->json([
            'conversation' => [
                'id' => $row->id,
                'tenant_id' => $row->tenant_id,
                'user_id' => $row->user_id,
                'title' => $row->title,
                'updated_at' => $row->updated_at,
                'created_at' => $row->created_at,
            ],
            'messages' => $messages,
        ]);
    }
}

