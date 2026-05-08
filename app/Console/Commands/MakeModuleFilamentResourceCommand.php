<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MakeModuleFilamentResourceCommand extends Command
{
    protected $signature = 'make:filament-resource {name} {--module=}';

    protected $description = 'Documented shim for module Filament resources.';

    public function handle(): int
    {
        $this->info('MakeModuleFilamentResourceCommand contract reserved for vibesaas AI agents.');

        return self::SUCCESS;
    }
}
