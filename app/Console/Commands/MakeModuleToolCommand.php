<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeModuleToolCommand extends Command
{
    protected $signature = 'make:module-tool {name : Example: Crm/FindDeals}';

    protected $description = 'Create a laravel/ai Tool class inside a module.';

    public function handle(): int
    {
        [$module, $tool] = explode('/', $this->argument('name')) + [null, null];

        if (! $module || ! $tool) {
            $this->error('Use Module/ToolName.');

            return self::FAILURE;
        }

        $module = str($module)->studly()->toString();
        $tool = str($tool)->studly()->toString();
        $path = app_path("Modules/{$module}/Ai/Tools/{$tool}.php");
        File::ensureDirectoryExists(dirname($path));
        File::put($path, "<?php\nnamespace App\\Modules\\{$module}\\Ai\\Tools;\nuse Illuminate\\Contracts\\JsonSchema\\JsonSchema;\nuse Laravel\\Ai\\Contracts\\Tool;\nuse Laravel\\Ai\\Tools\\Request;\nuse Stringable;\nclass {$tool} implements Tool { public function description(): Stringable|string { return 'Describe this tool before use.'; } public function handle(Request \$request): Stringable|string { return 'ok'; } public function schema(JsonSchema \$schema): array { return []; } }\n");
        $this->info("Module tool {$module}/{$tool} created.");

        return self::SUCCESS;
    }
}
