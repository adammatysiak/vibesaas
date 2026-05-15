<?php

namespace App\Core\Compliance;

use App\Models\User;
use App\Modules\Compliance\Models\ActivityLog;
use App\Modules\Compliance\Models\ConsentLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GdprExporter
{
    /**
     * @return array<string,mixed>
     */
    public function export(User $user): array
    {
        $userId = $this->normalizeUserId($user->getKey());
        $activityLogs = $this->activityLogs($userId);
        $consentLogs = $this->consentLogs($userId);
        $conversations = $this->agentConversations($userId);

        return [
            'user' => $user->only(['id', 'name', 'email', 'created_at']),
            'activity_logs' => $activityLogs,
            'consent_logs' => $consentLogs,
            'agent_conversations' => $conversations,
            'csv' => [
                'user' => $this->toCsv([$user->only(['id', 'name', 'email', 'created_at'])]),
                'activity_logs' => $this->toCsv($activityLogs),
                'consent_logs' => $this->toCsv($consentLogs),
                'agent_conversations' => $this->toCsv(collect($conversations)->map(fn (array $row): array => [
                    'id' => $row['id'],
                    'title' => $row['title'],
                    'created_at' => $row['created_at'],
                    'updated_at' => $row['updated_at'],
                    'messages_count' => $this->messageCount($row['messages'] ?? []),
                ])->values()->all()),
            ],
            'generated_at' => now()->toISOString(),
        ];
    }

    /**
     * @return array<int,array<string,mixed>>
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
     * @return array<int,array<string,mixed>>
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
            ->values()
            ->all();
    }

    /**
     * @return array<int,array<string,mixed>>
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
            ->map(function ($row): array {
                $consentedAt = $row->getAttribute('consented_at');
                $createdAt = $row->getAttribute('created_at');

                return [
                    'id' => $row->getKey(),
                    'tenant_id' => $row->getAttribute('tenant_id'),
                    'category' => $this->stringValue($row->getAttribute('category')),
                    'granted' => (bool) $row->getAttribute('granted'),
                    'consented_at' => $consentedAt instanceof \DateTimeInterface ? $consentedAt->format(DATE_ATOM) : null,
                    'created_at' => $createdAt instanceof \DateTimeInterface ? $createdAt->format(DATE_ATOM) : null,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @param  array<int,array<string,mixed>>  $rows
     */
    private function toCsv(array $rows): string
    {
        if ($rows === []) {
            return '';
        }

        $collection = collect($rows);

        $headers = $collection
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

            if (! is_string($value)) {
                $value = $value === null ? '' : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }

            $value = str_replace('"', '""', $value ?: '');

            return "\"{$value}\"";
        };

        $lines = [
            implode(',', array_map($encode, $headers)),
        ];

        foreach ($collection as $row) {
            $lines[] = implode(',', array_map(
                fn (string $header): string => $encode($row[$header] ?? ''),
                $headers,
            ));
        }

        return implode("\n", $lines)."\n";
    }

    private function normalizeUserId(mixed $value): int|string
    {
        if (is_int($value) || is_string($value)) {
            return $value;
        }

        return '';
    }

    private function messageCount(mixed $messages): int
    {
        return is_countable($messages) ? count($messages) : 0;
    }

    private function stringValue(mixed $value): string
    {
        if (is_string($value)) {
            return $value;
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        return '';
    }
}
