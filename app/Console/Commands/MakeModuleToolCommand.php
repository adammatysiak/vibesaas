<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeModuleToolCommand extends Command
{
    protected $signature = 'make:module-tool {name : Example: Crm/FindDeals} {--force : Overwrite an existing tool file}';

    protected $description = 'Create a laravel/ai Tool class inside a module by delegating to make:tool.';

    public function handle(): int
    {
        [$module, $tool] = $this->parseName($this->argument('name'));

        if (! $module || ! $tool) {
            $this->error('Use Module/ToolName.');

            return self::FAILURE;
        }

        if (! File::isDirectory(app_path("Modules/{$module}"))) {
            $this->error("Module {$module} does not exist. Create it first with `php artisan make:module {$module}`.");

            return self::FAILURE;
        }

        $status = $this->call('make:tool', [
            'name' => "App\\Modules\\{$module}\\Ai\\Tools\\{$tool}",
            '--force' => (bool) $this->option('force'),
        ]);

        if ($status !== self::SUCCESS) {
            return $status;
        }

        $this->info('Module tool created.');

        return self::SUCCESS;
    }

    /**
     * @return array{0:string|null,1:string|null}
     */
    private function parseName(string $name): array
    {
        $segments = array_values(array_filter(
            explode('/', str($name)->replace('\\', '/')->trim('/')->toString()),
            static fn (string $segment): bool => $segment !== ''
        ));

        if (count($segments) < 2) {
            return [null, null];
        }

        $module = str(array_shift($segments))->studly()->toString();
        $tool = collect($segments)
            ->map(static fn (string $segment): string => str($segment)->studly()->toString())
            ->implode('\\');

        return [$module, $tool];
    }
}
