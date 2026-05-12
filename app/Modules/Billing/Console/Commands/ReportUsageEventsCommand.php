<?php

namespace App\Modules\Billing\Console\Commands;

use App\Modules\Billing\Models\UsageEvent;
use App\Modules\Billing\Services\StripeMeterReporter;
use Illuminate\Console\Command;
use Throwable;

class ReportUsageEventsCommand extends Command
{
    protected $signature = 'billing:report-usage {--limit=500 : Maximum unreported events to process}';

    protected $description = 'Report unreported usage events to Stripe meters.';

    public function handle(StripeMeterReporter $reporter): int
    {
        $limit = max(1, (int) $this->option('limit'));

        $events = UsageEvent::query()
            ->whereNull('reported_at')
            ->orderBy('id')
            ->limit($limit)
            ->get();

        $reported = 0;

        foreach ($events as $event) {
            try {
                $reporter->report($event);
                $reported++;
            } catch (Throwable $exception) {
                $this->error("Failed to report usage event {$event->getKey()}: {$exception->getMessage()}");
            }
        }

        $this->info("Reported {$reported} usage event(s).");

        return self::SUCCESS;
    }
}
