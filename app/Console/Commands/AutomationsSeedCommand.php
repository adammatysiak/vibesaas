<?php

namespace App\Console\Commands;

use App\Modules\Automations\Models\AutomationWorkflow;
use App\Modules\Automations\Support\ReadyAutomations;
use Illuminate\Console\Command;

class AutomationsSeedCommand extends Command
{
    protected $signature = 'automations:seed';

    protected $description = 'Seed default AI-powered automations.';

    public function handle(): int
    {
        foreach (ReadyAutomations::all() as $automation) {
            AutomationWorkflow::query()->updateOrCreate(
                [
                    'name' => $automation['name'],
                    'trigger' => $automation['trigger'],
                ],
                [
                    'definition' => $automation['definition'],
                    'enabled' => true,
                ],
            );
        }

        $this->info('Default automations seeded (7 ready CRM/Helpdesk workflows).');

        return self::SUCCESS;
    }
}
