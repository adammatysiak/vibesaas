<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Modules\Directory\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class SaasInstallCommand extends Command
{
    protected $signature = 'saas:install {--stresstest : Seed large demo data}';

    protected $description = 'Install vibesaas defaults, demo tenant, and admin user.';

    public function handle(): int
    {
        $this->call('migrate', ['--force' => true]);
        $this->call('billing:sync');
        $tenant = Tenant::query()->firstOrCreate(['slug' => 'acme'], ['name' => 'Acme Demo', 'default_locale' => 'en', 'data_residency' => 'eu']);
        User::query()->firstOrCreate(['email' => 'admin@example.com'], ['name' => 'Admin', 'password' => Hash::make('admin1234'), 'tenant_id' => $tenant->id, 'locale' => 'en']);
        $this->info('vibesaas installed. Login: admin@example.com / admin1234 on acme.localhost');

        return self::SUCCESS;
    }
}
