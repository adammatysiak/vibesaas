<?php

namespace App\Core\Compliance;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GdprExporter
{
    public function export(User $user): array
    {
        return [
            'user' => $user->only(['id', 'name', 'email', 'created_at']),
            'agent_conversations' => $this->agentConversations($user->getKey()),
            'generated_at' => now()->toISOString(),
        ];
    }

    /**
     * @return list<array<string,mixed>>
     */
    private function agentConversations(int|string $userId): array
    {
        if (! Schema::hasTable('agent_conversations')) {
            return [];
        }

        $conversations = DB::table('agent_conversations')
            ->where('user_id', $userId)
            ->orderBy('created_at')
            ->get();

        if ($conversations->isEmpty()) {
            return [];
        }

        $messages = DB::table('agent_conversation_messages')
            ->whereIn('conversation_id', $conversations->pluck('id'))
            ->orderBy('created_at')
            ->get()
            ->groupBy('conversation_id');

        return $conversations
            ->map(fn ($c) => [
                'id' => $c->id,
                'title' => $c->title,
                'created_at' => $c->created_at,
                'updated_at' => $c->updated_at,
                'messages' => $messages->get($c->id, collect())->map(fn ($m) => (array) $m)->values()->all(),
            ])
            ->values()
            ->all();
    }
}
