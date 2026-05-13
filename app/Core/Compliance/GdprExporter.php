<?php

namespace App\Core\Compliance;

use App\Models\User;
use App\Modules\Compliance\Models\ActivityLog;
use App\Modules\Compliance\Models\ConsentLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GdprExporter
{
    public function export(User $user): array
    {
        $activityLogs = $this->activityLogs($user->getKey());
        $consentLogs = $this->consentLogs($user->getKey());
        $conversations = $this->agentConversations($user->getKey());

        return [
            'user' => $user->only(['id', 'name', 'email', 'created_at']),
            'activity_logs' => $activityLogs,
            'consent_logs' => $consentLogs,
            'agent_conversations' => $conversations,
            'csv' => [
                'user' => $this->toCsv(collect([$user->only(['id', 'name', 'email', 'created_at'])])),
                'activity_logs' => $this->toCsv(collect($activityLogs)),
                'consent_logs' => $this->toCsv(collect($consentLogs)),
                'agent_conversations' => $this->toCsv(collect($conversations)->map(fn (array $row): array => [
                    'id' => $row['id'],
                    'title' => $row['title'],
                    'created_at' => $row['created_at'],
                    'updated_at' => $row['updated_at'],
                    'messages_count' => count($row['messages'] ?? []),
                ])),
            ],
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

    /**
     * @return list<array<string,mixed>>
     */
    private function activityLogs(int|string $userId): array
    {
        if (! Schema::hasTable('activity_logs')) {
            return [];
        }

        return ActivityLog::query()
            ->withoutGlobalScopes()
            ->where('user_id', $userId)
            ->orderBy('id')
            ->get()
            ->map(fn (ActivityLog $row): array => [
                'id' => $row->id,
                'tenant_id' => $row->tenant_id,
                'event' => $row->event,
                'properties' => $row->properties,
                'created_at' => $row->created_at?->toISOString(),
            ])
            ->all();
    }

    /**
     * @return list<array<string,mixed>>
     */
    private function consentLogs(int|string $userId): array
    {
        if (! Schema::hasTable('consent_logs')) {
            return [];
        }

        return ConsentLog::query()
            ->withoutGlobalScopes()
            ->where('user_id', $userId)
            ->orderBy('id')
            ->get()
            ->map(fn (ConsentLog $row): array => [
                'id' => $row->id,
                'tenant_id' => $row->tenant_id,
                'category' => $row->category,
                'granted' => $row->granted,
                'consented_at' => $row->consented_at?->toISOString(),
                'created_at' => $row->created_at?->toISOString(),
            ])
            ->all();
    }

    /**
     * @param Collection<int,array<string,mixed>> $rows
     */
    private function toCsv(Collection $rows): string
    {
        if ($rows->isEmpty()) {
            return '';
        }

        $headers = $rows
            ->flatMap(fn (array $row) => array_keys($row))
            ->unique()
            ->values()
            ->all();

        $encode = static function (mixed $value): string {
            if (is_bool($value)) {
                return $value ? 'true' : 'false';
            }

            if (is_array($value)) {
                $value = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }

            $value = str_replace('"', '""', (string) $value);

            return "\"{$value}\"";
        };

        $lines = [
            implode(',', array_map($encode, $headers)),
        ];

        foreach ($rows as $row) {
            $lines[] = implode(',', array_map(
                fn (string $header): string => $encode($row[$header] ?? ''),
                $headers,
            ));
        }

        return implode("\n", $lines)."\n";
    }
}
