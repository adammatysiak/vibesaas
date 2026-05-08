<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeModuleCommand extends Command
{
    protected $signature = 'make:module {name}';

    protected $description = 'Create a vibesaas in-tree module skeleton.';

    public function handle(): int
    {
        $name = str($this->argument('name'))->studly()->toString();
        $base = app_path("Modules/{$name}");

        foreach (['Models', 'Policies', 'Http/Controllers', 'Http/Requests', 'Http/Resources', 'Http/Routes', 'Filament/Resources', 'Filament/Widgets', 'Filament/Pages', 'Database/Migrations', 'Database/Seeders', 'Database/Factories', 'Events', 'Listeners', 'Jobs', 'Workflows', 'Ai/Agents', 'Ai/Tools', 'Ai/Middleware', 'Permissions', 'Settings', 'Console/Commands', 'Frontend', 'Tests/Unit', 'Tests/Feature', 'docs'] as $dir) {
            File::ensureDirectoryExists("{$base}/{$dir}");
        }

        File::put("{$base}/module.json", json_encode(['id' => str($name)->lower()->toString(), 'name' => $name, 'dependencies' => [], 'capabilities' => []], JSON_PRETTY_PRINT));
        File::put("{$base}/Manifest.php", "<?php\nnamespace App\\Modules\\{$name};\nclass Manifest { public const ID = '".str($name)->lower()."'; public const NAME = '{$name}'; }\n");
        File::put("{$base}/ModuleServiceProvider.php", "<?php\nnamespace App\\Modules\\{$name};\nuse Illuminate\\Support\\Facades\\Route;\nuse Illuminate\\Support\\ServiceProvider;\nclass ModuleServiceProvider extends ServiceProvider { public function boot(): void { foreach (['api','web','portal'] as \$surface) { \$file = __DIR__.'/Http/Routes/'.\$surface.'.php'; if (is_file(\$file)) { Route::middleware(\$surface === 'api' ? ['api'] : ['web'])->group(\$file); } } } }\n");
        File::put("{$base}/Permissions/permissions.php", "<?php\nreturn ['".str($name)->lower().".view', '".str($name)->lower().".manage'];\n");
        File::put("{$base}/docs/spec.md", "# {$name} Module Spec\n");

        $this->info("Module {$name} created.");

        return self::SUCCESS;
    }
}
