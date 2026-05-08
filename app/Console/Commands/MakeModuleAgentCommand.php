<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeModuleAgentCommand extends Command
{
    protected $signature = 'make:module-agent {name : Example: Crm/DealCoach}';

    protected $description = 'Create a laravel/ai Agent class inside a module.';

    public function handle(): int
    {
        [$module, $agent] = explode('/', $this->argument('name')) + [null, null];

        if (! $module || ! $agent) {
            $this->error('Use Module/AgentName.');

            return self::FAILURE;
        }

        $module = str($module)->studly()->toString();
        $agent = str($agent)->studly()->toString();
        $path = app_path("Modules/{$module}/Ai/Agents/{$agent}.php");
        File::ensureDirectoryExists(dirname($path));
        File::put($path, "<?php\nnamespace App\\Modules\\{$module}\\Ai\\Agents;\nuse App\\Core\\Ai\\BaseTenantAgent;\nuse Laravel\\Ai\\Contracts\\Agent;\nclass {$agent} extends BaseTenantAgent implements Agent { public function instructions(): string { return 'Describe this agent before use.'; } }\n");
        $this->info("Module agent {$module}/{$agent} created.");

        return self::SUCCESS;
    }
}
