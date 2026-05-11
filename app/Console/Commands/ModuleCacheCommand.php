<?php

namespace App\Console\Commands;

use App\Core\Modularity\ModuleManager;
use Illuminate\Console\Command;

class ModuleCacheCommand extends Command
{
    protected $signature = 'module:cache {--clear : Remove the cached discovery file}';

    protected $description = 'Build or clear the cached module discovery + dependency order.';

    public function handle(ModuleManager $manager): int
    {
        if ($this->option('clear')) {
            $manager->clearCache();
            $this->info('Module cache cleared.');

            return self::SUCCESS;
        }

        $file = $manager->cache();
        $this->info("Module cache written to {$file}.");

        return self::SUCCESS;
    }
}
