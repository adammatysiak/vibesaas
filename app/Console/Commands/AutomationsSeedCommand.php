<?php

namespace App\Console\Commands;

use App\Modules\Automations\Models\AutomationWorkflow;
use Illuminate\Console\Command;

class AutomationsSeedCommand extends Command
{
    protected $signature = 'automations:seed';

    protected $description = 'Seed default AI-powered automations.';

    public function handle(): int
    {
        foreach ([
            ['Ticket triage', 'ticket.created', 'App\\Modules\\Helpdesk\\Ai\\Agents\\TicketTriageAgent'],
            ['Reply drafter', 'ticket.message.created', 'App\\Modules\\Helpdesk\\Ai\\Agents\\ReplyDrafterAgent'],
            ['Thread summarizer', 'daily', 'App\\Modules\\Crm\\Ai\\Agents\\ThreadSummarizerAgent'],
            ['Deal tagger', 'deal.updated', 'App\\Modules\\Crm\\Ai\\Agents\\DealTaggerAgent'],
            ['Order anomaly detector', 'order.created', 'App\\Modules\\Oms\\Ai\\Agents\\OrderAnomalyAgent'],
            ['Weekly digest', 'weekly', 'App\\Modules\\Notifications\\Ai\\Agents\\WeeklyDigestAgent'],
        ] as [$name, $trigger, $agent]) {
            AutomationWorkflow::query()->firstOrCreate(
                ['name' => $name, 'trigger' => $trigger],
                ['definition' => ['agent' => $agent], 'enabled' => true]
            );
        }

        $this->info('Default automations seeded.');

        return self::SUCCESS;
    }
}
