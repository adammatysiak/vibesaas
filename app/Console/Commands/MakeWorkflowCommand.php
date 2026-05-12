<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeWorkflowCommand extends Command
{
    protected $signature = 'make:workflow {module : Module name (example: Crm)} {name : Workflow name (example: summarize-overdue-deals)} {--force : Overwrite an existing workflow file}';

    protected $description = 'Create a module workflow definition.';

    public function handle(): int
    {
        $module = str($this->argument('module'))->studly()->toString();

        if (! File::isDirectory(app_path("Modules/{$module}"))) {
            $this->error("Module {$module} does not exist. Create it first with `php artisan make:module {$module}`.");

            return self::FAILURE;
        }

        $relativePath = $this->normalizeName($this->argument('name'));
        if ($relativePath === null) {
            $this->error('Workflow name cannot be empty.');

            return self::FAILURE;
        }

        $path = app_path("Modules/{$module}/Workflows/{$relativePath}.php");

        if (File::exists($path) && ! $this->option('force')) {
            $this->error("Workflow already exists at {$path}. Use --force to overwrite.");

            return self::FAILURE;
        }

        File::ensureDirectoryExists(dirname($path));
        File::put($path, "<?php\nreturn [\n    'trigger' => 'manual',\n    'conditions' => [],\n    'actions' => [],\n];\n");
        $this->info("Workflow {$module}/{$relativePath} created.");

        return self::SUCCESS;
    }

    private function normalizeName(string $name): ?string
    {
        $segments = array_values(array_filter(
            explode('/', str($name)->replace('\\', '/')->trim('/')->toString()),
            static fn (string $segment): bool => $segment !== ''
        ));

        if ($segments === []) {
            return null;
        }

        return collect($segments)
            ->map(static fn (string $segment): string => str($segment)->kebab()->toString())
            ->implode('/');
    }
}
