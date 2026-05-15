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
        $limitOption = $this->option('limit');
        $limit = max(1, is_numeric($limitOption) ? (int) $limitOption : 500);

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
                $eventKey = $event->getKey();
                $eventId = is_string($eventKey) || is_int($eventKey) ? (string) $eventKey : 'unknown';
                $this->error("Failed to report usage event {$eventId}: {$exception->getMessage()}");
            }
        }

        $this->info("Reported {$reported} usage event(s).");

        return self::SUCCESS;
    }
}
