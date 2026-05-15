<?php

namespace App\Core\Audit;

use App\Core\Tenancy\TenantContext;
use App\Modules\Compliance\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Tamper-evident activity logger.
 *
 * Each row's `hash` is sha256( previous_hash || tenant_id || user_id || event ||
 * json(properties) || created_at_iso ). `previous_hash` points at the prior row for the
 * same tenant under a row lock — yielding a per-tenant hash chain that can be verified
 * offline via `verify()`.
 */
class ActivityLogger
{
    private const REDACT_KEYS = ['password', 'token', 'secret', 'api_key', 'authorization', 'cookie'];

    /**
     * @param  array<mixed,mixed>  $properties
     */
    public function log(string $event, array $properties = []): ActivityLog
    {
        $properties = $this->redact($properties);
        $tenantId = app(TenantContext::class)->id();
        $userId = Auth::id();
        $hashChainEnabled = (bool) config('vibesaas.audit_hash_chain_enabled', true);

        return DB::transaction(function () use ($event, $properties, $tenantId, $userId, $hashChainEnabled): ActivityLog {
            $previousHash = null;
            if ($hashChainEnabled) {
                $previous = ActivityLog::query()
                    ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId), fn ($q) => $q->whereNull('tenant_id'))
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->first();

                $previousHash = $previous?->hash;
            }

            $createdAt = now();
            $hash = $hashChainEnabled
                ? $this->chainHash($previousHash, $tenantId, $userId, $event, $properties, $createdAt->toIso8601String())
                : null;

            return ActivityLog::query()->create([
                'tenant_id' => $tenantId,
                'user_id' => $userId,
                'event' => $event,
                'properties' => $properties,
                'previous_hash' => $previousHash,
                'hash' => $hash,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        });
    }

    /**
     * Walks the per-tenant chain and returns the id of the first broken row, or null when intact.
     */
    public function verify(?string $tenantId = null): ?int
    {
        if (! config('vibesaas.audit_hash_chain_enabled', true)) {
            return null;
        }

        $previousHash = null;
        $rows = ActivityLog::query()
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId), fn ($q) => $q->whereNull('tenant_id'))
            ->orderBy('id')
            ->cursor();

        foreach ($rows as $row) {
            $rowProperties = $row->getAttribute('properties');
            $properties = [];
            if (is_array($rowProperties)) {
                $properties = $rowProperties;
            } elseif (is_string($rowProperties)) {
                $decodedProperties = json_decode($rowProperties, true);
                if (is_array($decodedProperties)) {
                    $properties = $decodedProperties;
                }
            }

            $expected = $this->chainHash(
                $previousHash,
                $row->tenant_id,
                $row->user_id,
                $row->event,
                $properties,
                $row->created_at?->toIso8601String() ?? '',
            );

            if ($expected !== $row->hash || $row->previous_hash !== $previousHash) {
                return (int) $row->id;
            }
            $previousHash = $row->hash;
        }

        return null;
    }

    /**
     * @param  array<mixed,mixed>  $properties
     */
    private function chainHash(?string $previousHash, mixed $tenantId, mixed $userId, string $event, array $properties, string $createdAt): string
    {
        return hash('sha256', implode('|', [
            $this->stringify($previousHash),
            $this->stringify($tenantId),
            $this->stringify($userId),
            $event,
            json_encode($properties, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '{}',
            $createdAt,
        ]));
    }

    /**
     * @param  array<mixed,mixed>  $properties
     * @return array<mixed,mixed>
     */
    private function redact(array $properties): array
    {
        foreach ($properties as $key => $value) {
            if (in_array(strtolower((string) $key), self::REDACT_KEYS, true)) {
                $properties[$key] = '[redacted]';
            } elseif (is_array($value)) {
                $properties[$key] = $this->redact($value);
            }
        }

        return $properties;
    }

    private function stringify(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '';
    }
}
