<?php

namespace App\Core\Events;

use App\Modules\Webhooks\Models\OutboxEvent;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Facades\DB;

/**
 * Drains the transactional outbox. Each row is dispatched onto the Laravel event bus
 * under a row-level lock so subscribers (workflow listeners, webhook listeners) get
 * at-least-once delivery even with concurrent workers.
 */
class OutboxDispatcher
{
    public function __construct(private readonly Dispatcher $events) {}

    public function drain(int $limit = 100): int
    {
        $ids = OutboxEvent::query()
            ->where('status', 'pending')
            ->where(fn ($q) => $q->whereNull('available_at')->orWhere('available_at', '<=', now()))
            ->orderBy('id')
            ->limit($limit)
            ->pluck('id');

        $processed = 0;
        foreach ($ids as $id) {
            if (! is_numeric($id)) {
                continue;
            }

            $this->dispatchById((int) $id) and $processed++;
        }

        return $processed;
    }

    public function dispatchById(int $id): bool
    {
        return DB::transaction(function () use ($id): bool {
            $row = OutboxEvent::query()->whereKey($id)->lockForUpdate()->first();
            if (! $row || $row->status !== 'pending') {
                return false;
            }
            $this->dispatch($row);

            return true;
        });
    }

    private function dispatch(OutboxEvent $row): void
    {
        try {
            $this->events->dispatch('outbox.'.$row->type, [$row]);
            $this->events->dispatch(new DomainEventDispatched($row->type, (array) $row->payload, $row->tenant_id));

            $row->forceFill([
                'status' => 'dispatched',
                'attempts' => $row->attempts + 1,
            ])->save();
        } catch (\Throwable $e) {
            $attempts = $row->attempts + 1;
            $row->forceFill([
                'status' => $attempts >= 5 ? 'dead' : 'pending',
                'attempts' => $attempts,
                'available_at' => now()->addSeconds(min(3600, 30 * (2 ** $attempts))),
                'payload' => array_merge((array) $row->payload, ['_last_error' => $e->getMessage()]),
            ])->save();
        }
    }
}
