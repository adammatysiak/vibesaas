<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SaasInstallCommand extends Command
{
    protected $signature = 'saas:install {--stresstest : Seed large demo data}';

    protected $description = 'Install vibesaas defaults, demo tenant, and admin user.';

    public function handle(): int
    {
        $this->call('migrate', ['--force' => true]);
        $this->call('demo:seed', ['--tenant' => 'acme']);

        if ($this->option('stresstest')) {
            $this->warn('The --stresstest option is reserved for future large-volume fixtures.');
        }

        $this->info('vibesaas installed with demo data. Login: admin@example.com / admin1234 on acme.localhost');

        return self::SUCCESS;
    }
}
