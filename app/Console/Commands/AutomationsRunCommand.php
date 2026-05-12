<?php

namespace App\Console\Commands;

use App\Modules\Automations\Models\AutomationWorkflow;
use App\Modules\Automations\Services\AutomationRunner;
use App\Modules\Automations\Services\WorkflowSchedule;
use Illuminate\Console\Command;

class AutomationsRunCommand extends Command
{
    protected $signature = 'automations:run {trigger? : Trigger name to run} {--scheduled : Run only workflows that are due on the schedule}';

    protected $description = 'Run enabled vibesaas automations.';

    public function handle(AutomationRunner $runner, WorkflowSchedule $schedule): int
    {
        $workflows = AutomationWorkflow::query()
            ->where('enabled', true)
            ->when($this->argument('trigger'), fn ($query, $trigger) => $query->where('trigger', $trigger))
            ->get();

        if ($this->option('scheduled')) {
            $workflows = $workflows->filter(fn (AutomationWorkflow $workflow): bool => $schedule->isDue($workflow));
        }

        $ran = 0;

        $workflows->each(function (AutomationWorkflow $workflow) use ($runner, &$ran): void {
            $runner->run($workflow);
            $ran++;
        });

        $this->info("Automation run complete. Executed {$ran} workflow(s).");

        return self::SUCCESS;
    }
}
