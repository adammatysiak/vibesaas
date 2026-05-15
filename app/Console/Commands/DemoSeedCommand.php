<?php

namespace App\Console\Commands;

use App\Core\Billing\UsageMeter;
use App\Core\Tenancy\RlsBootstrapper;
use App\Core\Tenancy\TenantContext;
use App\Models\User;
use App\Modules\AiHub\Models\TenantAiCredential;
use App\Modules\Billing\Models\UsageEvent;
use App\Modules\Catalog\Models\Product;
use App\Modules\Crm\Models\Company;
use App\Modules\Crm\Models\Contact;
use App\Modules\Crm\Models\Deal;
use App\Modules\Directory\Models\Organization;
use App\Modules\Directory\Models\Tenant;
use App\Modules\Helpdesk\Models\Ticket;
use App\Modules\Inventory\Models\Warehouse;
use App\Modules\Notifications\Models\NotificationRoute;
use App\Modules\Oms\Models\Order;
use App\Modules\Webhooks\Models\WebhookEndpoint;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DemoSeedCommand extends Command
{
    protected $signature = 'demo:seed {--tenant=acme : Tenant slug for demo data}';

    protected $description = 'Seed repeatable demo tenant data for docs, screenshots, and walkthroughs.';

    public function handle(TenantContext $tenants, RlsBootstrapper $rls, UsageMeter $meter): int
    {
        $tenantSlug = Str::of((string) $this->option('tenant'))->trim()->slug()->value() ?: 'acme';
        $tenantName = Str::of($tenantSlug)->replace('-', ' ')->title()->append(' Demo')->value();

        $tenant = Tenant::query()->updateOrCreate(
            ['slug' => $tenantSlug],
            ['name' => $tenantName, 'default_locale' => 'en', 'data_residency' => 'eu'],
        );

        $admin = User::query()->withoutGlobalScopes()->firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin1234'),
                'tenant_id' => $tenant->id,
                'locale' => 'en',
            ],
        );

        if ($admin->tenant_id !== $tenant->id || ! Hash::check('admin1234', (string) $admin->password)) {
            $admin->forceFill([
                'tenant_id' => $tenant->id,
                'password' => Hash::make('admin1234'),
                'locale' => $admin->locale ?: 'en',
            ])->save();
        }

        if (Schema::hasTable('tenant_user')) {
            $admin->tenants()->syncWithoutDetaching([$tenant->id => ['role' => 'owner']]);
        }

        $tenants->set($tenant);
        $rls->apply($tenant->id);

        $this->call('billing:sync');
        $this->seedDirectory($tenant);
        $this->seedBusinessData();
        $this->seedAiHubConfig($tenant->id);
        $this->call('automations:seed');
        $this->seedUsage($meter, $tenant->id);

        $rls->apply(null);
        $tenants->set(null);

        $this->info("Demo data seeded for tenant {$tenant->slug}.");
        $this->line('Login: admin@example.com / admin1234');

        return self::SUCCESS;
    }

    private function seedDirectory(Tenant $tenant): void
    {
        $hq = Organization::query()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'name' => 'Acme HQ',
            ],
            [],
        );

        Organization::query()->updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'name' => 'Support Team',
            ],
            [
                'parent_id' => $hq->id,
            ],
        );
    }

    private function seedBusinessData(): void
    {
        Company::query()->updateOrCreate(
            ['name' => 'Globex Corp'],
            ['status' => 'active', 'data' => ['segment' => 'enterprise', 'country' => 'DE']],
        );

        Company::query()->updateOrCreate(
            ['name' => 'Soylent Logistics'],
            ['status' => 'active', 'data' => ['segment' => 'mid-market', 'country' => 'PL']],
        );

        Contact::query()->updateOrCreate(
            ['name' => 'Ada Lovelace'],
            ['status' => 'qualified', 'data' => ['email' => 'ada@example.test', 'channel' => 'inbound']],
        );

        Contact::query()->updateOrCreate(
            ['name' => 'Grace Hopper'],
            ['status' => 'customer', 'data' => ['email' => 'grace@example.test', 'channel' => 'partner']],
        );

        Deal::query()->updateOrCreate(
            ['name' => 'Globex Expansion 2026'],
            ['status' => 'proposal', 'data' => ['amount' => 42000, 'currency' => 'USD']],
        );

        Deal::query()->updateOrCreate(
            ['name' => 'Soylent Renewal Q3'],
            ['status' => 'negotiation', 'data' => ['amount' => 18000, 'currency' => 'EUR']],
        );

        Product::query()->updateOrCreate(
            ['name' => 'Vibe CRM Suite'],
            ['status' => 'active', 'data' => ['sku' => 'CRM-SUITE', 'category' => 'software']],
        );

        Product::query()->updateOrCreate(
            ['name' => 'Helpdesk Pro'],
            ['status' => 'active', 'data' => ['sku' => 'HELPDESK-PRO', 'category' => 'software']],
        );

        Order::query()->updateOrCreate(
            ['name' => 'ORD-2026-0001'],
            ['status' => 'paid', 'data' => ['total' => 8900, 'currency' => 'USD']],
        );

        Order::query()->updateOrCreate(
            ['name' => 'ORD-2026-0002'],
            ['status' => 'processing', 'data' => ['total' => 4600, 'currency' => 'EUR']],
        );

        Warehouse::query()->updateOrCreate(
            ['name' => 'Main Warehouse'],
            ['status' => 'active', 'data' => ['city' => 'Warsaw']],
        );

        Ticket::query()->updateOrCreate(
            ['name' => 'Ticket #1001'],
            ['status' => 'open', 'data' => ['subject' => 'Billing question', 'priority' => 'high']],
        );

        Ticket::query()->updateOrCreate(
            ['name' => 'Ticket #1002'],
            ['status' => 'pending', 'data' => ['subject' => 'Portal onboarding', 'priority' => 'medium']],
        );

        NotificationRoute::query()->updateOrCreate(
            ['name' => 'Order shipped routing'],
            ['status' => 'active', 'data' => ['channels' => ['mail', 'slack']]],
        );

        WebhookEndpoint::query()->updateOrCreate(
            ['name' => 'CRM Events Endpoint'],
            ['status' => 'active', 'data' => ['url' => 'https://example.invalid/webhooks/crm']],
        );
    }

    private function seedAiHubConfig(string $tenantId): void
    {
        TenantAiCredential::query()->updateOrCreate(
            ['tenant_id' => $tenantId, 'provider' => 'ollama'],
            ['encrypted_key' => 'demo-ollama-local', 'default_model' => 'llama3.1:8b', 'enabled' => true],
        );
    }

    private function seedUsage(UsageMeter $meter, string $tenantId): void
    {
        foreach ([
            'api.requests' => 240,
            'ai.tokens.input' => 18000,
            'ai.tokens.output' => 6200,
            'ai.tokens.platform-fallback' => 1400,
        ] as $event => $quantity) {
            $alreadySeeded = UsageEvent::query()
                ->where('tenant_id', $tenantId)
                ->where('meter', $event)
                ->get()
                ->contains(function (UsageEvent $usage): bool {
                    $metadata = $usage->getAttribute('metadata');

                    return is_array($metadata) && ($metadata['source'] ?? null) === 'demo_seed';
                });

            if (! $alreadySeeded) {
                $meter->record($event, $quantity, ['source' => 'demo_seed']);
            }
        }
    }
}
