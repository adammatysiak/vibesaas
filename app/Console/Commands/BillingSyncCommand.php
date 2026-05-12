<?php

namespace App\Console\Commands;

use App\Modules\Billing\Models\BillingMeter;
use App\Modules\Billing\Models\BillingPlan;
use Illuminate\Console\Command;

class BillingSyncCommand extends Command
{
    protected $signature = 'billing:sync';

    protected $description = 'Seed vibesaas default subscription plans and usage meters.';

    public function handle(): int
    {
        BillingPlan::query()->firstOrCreate(['slug' => 'starter'], ['name' => 'Starter', 'trial_days' => 14, 'features' => ['crm', 'helpdesk', 'ai']]);
        BillingPlan::query()->firstOrCreate(['slug' => 'scale'], ['name' => 'Scale', 'trial_days' => 14, 'features' => ['crm', 'helpdesk', 'ai', 'automation']]);

        foreach (['ai.tokens.input', 'ai.tokens.output', 'ai.tokens.platform-fallback', 'api.requests'] as $meter) {
            BillingMeter::query()->firstOrCreate(['event_name' => $meter], ['name' => str($meter)->headline()->toString()]);
        }

        $this->info('Billing plans and meters synced.');

        return self::SUCCESS;
    }
}
