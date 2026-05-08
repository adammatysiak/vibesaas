<?php

namespace App\Console\Commands;

use App\Jobs\DrainOutboxEvent;
use App\Modules\Webhooks\Models\OutboxEvent;
use Illuminate\Console\Command;

class OutboxDrainCommand extends Command
{
    protected $signature = 'outbox:drain {--limit=100}';

    protected $description = 'Queue pending outbox events for delivery.';

    public function handle(): int
    {
        OutboxEvent::query()
            ->where('status', 'pending')
            ->limit((int) $this->option('limit'))
            ->pluck('id')
            ->each(fn (int $id) => DrainOutboxEvent::dispatch($id));

        $this->info('Pending outbox events queued.');

        return self::SUCCESS;
    }
}
