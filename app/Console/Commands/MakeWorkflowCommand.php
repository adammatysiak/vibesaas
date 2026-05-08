<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeWorkflowCommand extends Command
{
    protected $signature = 'make:workflow {module} {name}';

    protected $description = 'Create a module workflow definition.';

    public function handle(): int
    {
        $module = str($this->argument('module'))->studly()->toString();
        $name = str($this->argument('name'))->kebab()->toString();
        $path = app_path("Modules/{$module}/Workflows/{$name}.php");
        File::ensureDirectoryExists(dirname($path));
        File::put($path, "<?php\nreturn [\n    'trigger' => 'manual',\n    'conditions' => [],\n    'actions' => [],\n];\n");
        $this->info("Workflow {$module}/{$name} created.");

        return self::SUCCESS;
    }
}
