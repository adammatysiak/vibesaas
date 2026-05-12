<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

function moduleGeneratorTempModule(string $prefix): string
{
    return 'Tmp'.Str::studly($prefix).Str::random(8);
}

function removeGeneratedModule(string $module): void
{
    File::deleteDirectory(app_path("Modules/{$module}"));
}

it('scaffolds a module with routes, permissions, docs, and tests', function () {
    $module = moduleGeneratorTempModule('scaffold');
    $modulePath = app_path("Modules/{$module}");

    try {
        $this->artisan('make:module', ['name' => $module])->assertExitCode(0);

        expect(File::exists("{$modulePath}/module.json"))->toBeTrue()
            ->and(File::exists("{$modulePath}/Manifest.php"))->toBeTrue()
            ->and(File::exists("{$modulePath}/ModuleServiceProvider.php"))->toBeTrue()
            ->and(File::exists("{$modulePath}/Http/Routes/api.php"))->toBeTrue()
            ->and(File::exists("{$modulePath}/Http/Routes/web.php"))->toBeTrue()
            ->and(File::exists("{$modulePath}/Http/Routes/portal.php"))->toBeTrue()
            ->and(File::exists("{$modulePath}/Permissions/permissions.php"))->toBeTrue()
            ->and(File::exists("{$modulePath}/docs/spec.md"))->toBeTrue()
            ->and(File::exists("{$modulePath}/Tests/Feature/SmokeTest.php"))->toBeTrue();
    } finally {
        removeGeneratedModule($module);
    }
});

it('generates module agents by delegating to make:agent', function () {
    $module = moduleGeneratorTempModule('agent');
    $agentPath = app_path("Modules/{$module}/Ai/Agents/DealCoach.php");

    try {
        $this->artisan('make:module', ['name' => $module])->assertExitCode(0);
        $this->artisan('make:module-agent', ['name' => "{$module}/DealCoach"])->assertExitCode(0);

        expect(File::exists($agentPath))->toBeTrue()
            ->and(File::get($agentPath))->toContain('namespace App\\Modules\\'.$module.'\\Ai\\Agents;')
            ->toContain('class DealCoach')
            ->toContain('use Laravel\\Ai\\Promptable;');
    } finally {
        removeGeneratedModule($module);
    }
});

it('generates module tools by delegating to make:tool', function () {
    $module = moduleGeneratorTempModule('tool');
    $toolPath = app_path("Modules/{$module}/Ai/Tools/FindDeals.php");

    try {
        $this->artisan('make:module', ['name' => $module])->assertExitCode(0);
        $this->artisan('make:module-tool', ['name' => "{$module}/FindDeals"])->assertExitCode(0);

        expect(File::exists($toolPath))->toBeTrue()
            ->and(File::get($toolPath))->toContain('namespace App\\Modules\\'.$module.'\\Ai\\Tools;')
            ->toContain('class FindDeals implements Tool')
            ->toContain('public function schema(JsonSchema $schema): array');
    } finally {
        removeGeneratedModule($module);
    }
});

it('creates workflow definitions inside module workflows', function () {
    $module = moduleGeneratorTempModule('workflow');
    $workflowPath = app_path("Modules/{$module}/Workflows/daily/summary-report.php");

    try {
        $this->artisan('make:module', ['name' => $module])->assertExitCode(0);
        $this->artisan('make:workflow', ['module' => $module, 'name' => 'daily/summary-report'])->assertExitCode(0);

        expect(File::exists($workflowPath))->toBeTrue()
            ->and(File::get($workflowPath))->toContain("'trigger' => 'manual'");
    } finally {
        removeGeneratedModule($module);
    }
});

it('creates module-scoped filament resources', function () {
    $module = moduleGeneratorTempModule('filament');
    $resourcePath = app_path("Modules/{$module}/Filament/Resources/ContactResource.php");
    $pagePath = app_path("Modules/{$module}/Filament/Resources/ContactResource/Pages/ManageContact.php");

    try {
        $this->artisan('make:module', ['name' => $module])->assertExitCode(0);
        $this->artisan('make:filament-resource', ['name' => 'Contact', '--module' => $module])->assertExitCode(0);

        expect(File::exists($resourcePath))->toBeTrue()
            ->and(File::exists($pagePath))->toBeTrue()
            ->and(File::get($resourcePath))->toContain('namespace App\\Modules\\'.$module.'\\Filament\\Resources;')
            ->toContain('class ContactResource extends Resource')
            ->toContain('Pages\ManageContact::route(\'/\')')
            ->and(File::get($pagePath))->toContain('class ManageContact extends ManageRecords');
    } finally {
        removeGeneratedModule($module);
    }
});
