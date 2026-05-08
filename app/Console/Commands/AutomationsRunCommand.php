<?php

namespace App\Console\Commands;

use App\Modules\Automations\Models\AutomationWorkflow;
use App\Modules\Automations\Services\AutomationRunner;
use Illuminate\Console\Command;

class AutomationsRunCommand extends Command
{
    protected $signature = 'automations:run {trigger? : Trigger name to run}';

    protected $description = 'Run enabled vibesaas automations.';

    public function handle(AutomationRunner $runner): int
    {
        AutomationWorkflow::query()
            ->where('enabled', true)
            ->when($this->argument('trigger'), fn ($query, $trigger) => $query->where('trigger', $trigger))
            ->get()
            ->each(fn (AutomationWorkflow $workflow) => $runner->run($workflow));

        $this->info('Automation run complete.');

        return self::SUCCESS;
    }
}
