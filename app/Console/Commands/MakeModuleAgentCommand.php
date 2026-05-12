<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeModuleAgentCommand extends Command
{
    protected $signature = 'make:module-agent {name : Example: Crm/DealCoach} {--structured : Generate structured output schema boilerplate} {--force : Overwrite an existing agent file}';

    protected $description = 'Create a laravel/ai Agent class inside a module by delegating to make:agent.';

    public function handle(): int
    {
        [$module, $agent] = $this->parseName($this->argument('name'));

        if (! $module || ! $agent) {
            $this->error('Use Module/AgentName.');

            return self::FAILURE;
        }

        if (! File::isDirectory(app_path("Modules/{$module}"))) {
            $this->error("Module {$module} does not exist. Create it first with `php artisan make:module {$module}`.");

            return self::FAILURE;
        }

        $status = $this->call('make:agent', [
            'name' => "App\\Modules\\{$module}\\Ai\\Agents\\{$agent}",
            '--structured' => (bool) $this->option('structured'),
            '--force' => (bool) $this->option('force'),
        ]);

        if ($status !== self::SUCCESS) {
            return $status;
        }

        $this->info('Module agent created.');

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
        $agent = collect($segments)
            ->map(static fn (string $segment): string => str($segment)->studly()->toString())
            ->implode('\\');

        return [$module, $agent];
    }
}
