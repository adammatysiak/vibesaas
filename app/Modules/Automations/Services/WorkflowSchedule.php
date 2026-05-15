<?php

namespace App\Modules\Automations\Services;

use App\Modules\Automations\Models\AutomationWorkflow;
use Carbon\CarbonInterface;

class WorkflowSchedule
{
    /** @var array<string, string> */
    private const LEGACY_TRIGGER_MAP = [
        'hourly' => 'hourly',
        'daily' => 'daily',
        'weekly' => 'weekly',
        'schedule.hourly' => 'hourly',
        'schedule.daily' => 'daily',
        'schedule.weekly' => 'weekly',
    ];

    public function isScheduled(AutomationWorkflow $workflow): bool
    {
        return $this->frequency($workflow) !== null;
    }

    public function isDue(AutomationWorkflow $workflow, ?CarbonInterface $now = null): bool
    {
        $now ??= now();
        $frequency = $this->frequency($workflow);
        if ($frequency === null) {
            return false;
        }

        return match ($frequency) {
            'hourly' => $this->isDueHourly($workflow, $now),
            'daily' => $this->isDueDaily($workflow, $now),
            'weekly' => $this->isDueWeekly($workflow, $now),
            default => false,
        };
    }

    private function frequency(AutomationWorkflow $workflow): ?string
    {
        $definitionFrequency = data_get($workflow->definition, 'schedule.frequency');
        if (is_string($definitionFrequency) && in_array($definitionFrequency, ['hourly', 'daily', 'weekly'], true)) {
            return $definitionFrequency;
        }

        return self::LEGACY_TRIGGER_MAP[strtolower(trim($workflow->trigger))] ?? null;
    }

    private function isDueHourly(AutomationWorkflow $workflow, CarbonInterface $now): bool
    {
        $minute = max(0, min(59, $this->intValue(data_get($workflow->definition, 'schedule.minute', 0), 0)));
        if ((int) $now->minute !== $minute) {
            return false;
        }

        $lastRanAt = $this->resolveLastRanAt($workflow);

        return $lastRanAt === null || $lastRanAt->lt($now->copy()->startOfHour());
    }

    private function isDueDaily(AutomationWorkflow $workflow, CarbonInterface $now): bool
    {
        if (! $this->isAtOrAfterTime($workflow, $now)) {
            return false;
        }

        $lastRanAt = $this->resolveLastRanAt($workflow);

        return $lastRanAt === null || $lastRanAt->lt($now->copy()->startOfDay());
    }

    private function isDueWeekly(AutomationWorkflow $workflow, CarbonInterface $now): bool
    {
        $weekday = max(1, min(7, $this->intValue(data_get($workflow->definition, 'schedule.weekday', 1), 1)));
        if ((int) $now->dayOfWeekIso !== $weekday) {
            return false;
        }

        if (! $this->isAtOrAfterTime($workflow, $now)) {
            return false;
        }

        $lastRanAt = $this->resolveLastRanAt($workflow);

        return $lastRanAt === null || $lastRanAt->lt($now->copy()->startOfWeek());
    }

    private function isAtOrAfterTime(AutomationWorkflow $workflow, CarbonInterface $now): bool
    {
        $atRaw = data_get($workflow->definition, 'schedule.at', '00:00');
        $at = is_string($atRaw) && $atRaw !== '' ? $atRaw : '00:00';
        [$hour, $minute] = array_pad(explode(':', $at), 2, '0');
        $targetHour = max(0, min(23, (int) $hour));
        $targetMinute = max(0, min(59, (int) $minute));

        return ((int) $now->hour > $targetHour)
            || ((int) $now->hour === $targetHour && (int) $now->minute >= $targetMinute);
    }

    private function resolveLastRanAt(AutomationWorkflow $workflow): ?CarbonInterface
    {
        $lastRanAt = $workflow->getAttribute('last_ran_at');

        return $lastRanAt instanceof CarbonInterface ? $lastRanAt : null;
    }

    private function intValue(mixed $value, int $fallback): int
    {
        return is_numeric($value) ? (int) $value : $fallback;
    }
}
