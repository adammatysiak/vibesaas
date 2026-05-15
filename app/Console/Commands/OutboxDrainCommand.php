<?php

namespace App\Console\Commands;

use App\Core\Events\OutboxDispatcher;
use App\Jobs\DrainOutboxEvent;
use App\Modules\Webhooks\Models\OutboxEvent;
use Illuminate\Console\Command;

class OutboxDrainCommand extends Command
{
    protected $signature = 'outbox:drain {--limit=100} {--sync : Drain synchronously instead of queueing jobs}';

    protected $description = 'Drain pending outbox events onto the event bus.';

    public function handle(OutboxDispatcher $dispatcher): int
    {
        $limitOption = $this->option('limit');
        $limit = is_numeric($limitOption) ? (int) $limitOption : 100;

        if ($this->option('sync')) {
            $count = $dispatcher->drain($limit);
            $this->info("Drained {$count} outbox event(s) synchronously.");

            return self::SUCCESS;
        }

        $ids = OutboxEvent::query()
            ->where('status', 'pending')
            ->where(fn ($q) => $q->whereNull('available_at')->orWhere('available_at', '<=', now()))
            ->orderBy('id')
            ->limit($limit)
            ->pluck('id');

        foreach ($ids as $id) {
            if (! is_numeric($id)) {
                continue;
            }

            DrainOutboxEvent::dispatch((int) $id);
        }

        $this->info(count($ids).' outbox event(s) queued.');

        return self::SUCCESS;
    }
}
