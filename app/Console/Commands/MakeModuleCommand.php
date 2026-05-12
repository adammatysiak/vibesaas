<?php

namespace App\Console\Commands;

use App\Core\Modularity\ModuleManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\Finder;

class MakeModuleCommand extends Command
{
    protected $signature = 'make:module {name}';

    protected $description = 'Create a vibesaas in-tree module skeleton from stubs/module/.';

    private const EMPTY_DIRS = [
        'Models',
        'Policies',
        'Http/Controllers',
        'Http/Requests',
        'Http/Resources',
        'Filament/Resources',
        'Filament/Widgets',
        'Filament/Pages',
        'Database/Migrations',
        'Database/Seeders',
        'Database/Factories',
        'Events',
        'Listeners',
        'Jobs',
        'Workflows',
        'Ai/Agents',
        'Ai/Tools',
        'Ai/Middleware',
        'Settings',
        'Console/Commands',
        'Frontend',
        'Tests/Unit',
    ];

    public function handle(ModuleManager $modules): int
    {
        $module = str($this->argument('name'))->studly()->toString();
        $tokens = [
            '{{module}}' => $module,
            '{{module_lower}}' => str($module)->lower()->toString(),
            '{{module_kebab}}' => str($module)->kebab()->toString(),
        ];

        $base = app_path("Modules/{$module}");
        if (File::isDirectory($base)) {
            $this->error("Module {$module} already exists at {$base}.");

            return self::FAILURE;
        }

        $stubRoot = base_path('stubs/module');
        if (! File::isDirectory($stubRoot)) {
            $this->error("Missing stubs/module/ directory at {$stubRoot}.");

            return self::FAILURE;
        }

        File::ensureDirectoryExists($base);
        foreach (self::EMPTY_DIRS as $dir) {
            File::ensureDirectoryExists("{$base}/{$dir}");
        }

        foreach (Finder::create()->files()->in($stubRoot)->name('*.stub') as $stub) {
            $relative = $stub->getRelativePathname();
            $target = "{$base}/".preg_replace('/\.stub$/', '', $relative);
            File::ensureDirectoryExists(dirname($target));
            File::put($target, strtr($stub->getContents(), $tokens));
        }

        // New module files should be discoverable immediately when module cache exists.
        $modules->clearCache();

        $this->info("Module {$module} created at {$base}.");

        return self::SUCCESS;
    }
}
