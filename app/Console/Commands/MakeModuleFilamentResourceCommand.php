<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeModuleFilamentResourceCommand extends Command
{
    protected $signature = 'make:filament-resource {name : Resource name (example: Contact)} {--module= : Owning module (example: Crm)} {--force : Overwrite existing generated files}';

    protected $description = 'Create a module-scoped Filament resource scaffold.';

    public function handle(): int
    {
        $moduleOption = $this->option('module');
        if (! is_string($moduleOption) || trim($moduleOption) === '') {
            $this->error('The --module option is required. Example: php artisan make:filament-resource Contact --module=Crm');

            return self::FAILURE;
        }

        $module = str($moduleOption)->studly()->toString();
        $modulePath = app_path("Modules/{$module}");

        if (! File::isDirectory($modulePath)) {
            $this->error("Module {$module} does not exist. Create it first with `php artisan make:module {$module}`.");

            return self::FAILURE;
        }

        $resourceNameArgument = $this->argument('name');
        if (! is_string($resourceNameArgument)) {
            $this->error('Resource name must be a string.');

            return self::FAILURE;
        }

        $parts = $this->parseResourceName($resourceNameArgument);
        if ($parts === null) {
            $this->error('Resource name cannot be empty.');

            return self::FAILURE;
        }

        ['namespaceSuffix' => $namespaceSuffix, 'model' => $model, 'resource' => $resource] = $parts;

        $resourceNamespace = 'App\\Modules\\'.$module.'\\Filament\\Resources'.($namespaceSuffix !== '' ? '\\'.$namespaceSuffix : '');
        $resourceClassFqn = $resourceNamespace.'\\'.$resource;
        $resourcePagesNamespace = $resourceClassFqn.'\\Pages';
        $modelFqn = 'App\\Modules\\'.$module.'\\Models'.($namespaceSuffix !== '' ? '\\'.$namespaceSuffix : '').'\\'.$model;

        $relative = ($namespaceSuffix !== '' ? str_replace('\\', '/', $namespaceSuffix).'/' : '').$resource;
        $resourcePath = app_path("Modules/{$module}/Filament/Resources/{$relative}.php");
        $managePagePath = app_path("Modules/{$module}/Filament/Resources/{$relative}/Pages/Manage{$model}.php");

        if (! $this->option('force') && (File::exists($resourcePath) || File::exists($managePagePath))) {
            $this->error('Filament resource already exists. Use --force to overwrite.');

            return self::FAILURE;
        }

        File::ensureDirectoryExists(dirname($resourcePath));
        File::ensureDirectoryExists(dirname($managePagePath));

        File::put($resourcePath, $this->buildResourceTemplate(
            resourceNamespace: $resourceNamespace,
            resource: $resource,
            resourcePagesNamespace: $resourcePagesNamespace,
            modelFqn: $modelFqn,
            model: $model,
            module: $module,
        ));
        File::put($managePagePath, $this->buildManagePageTemplate(
            resourcePagesNamespace: $resourcePagesNamespace,
            resourceClassFqn: $resourceClassFqn,
            resource: $resource,
            model: $model,
        ));

        $this->info("Module Filament resource {$module}/{$resource} created.");

        return self::SUCCESS;
    }

    /**
     * @return array{namespaceSuffix:string,model:string,resource:string}|null
     */
    private function parseResourceName(string $name): ?array
    {
        $segments = array_values(array_filter(
            explode('/', str($name)->replace('\\', '/')->trim('/')->toString()),
            static fn (string $segment): bool => $segment !== ''
        ));

        if ($segments === []) {
            return null;
        }

        $studlySegments = collect($segments)
            ->map(static fn (string $segment): string => str($segment)->studly()->toString())
            ->values();

        $last = $studlySegments->last();
        $model = str($last)->replaceEnd('Resource', '')->studly()->toString();
        if ($model === '') {
            return null;
        }

        return [
            'namespaceSuffix' => $studlySegments->slice(0, -1)->implode('\\'),
            'model' => $model,
            'resource' => "{$model}Resource",
        ];
    }

    private function buildResourceTemplate(
        string $resourceNamespace,
        string $resource,
        string $resourcePagesNamespace,
        string $modelFqn,
        string $model,
        string $module,
    ): string {
        $navigationLabel = str($model)->headline()->plural()->toString();
        $navigationGroup = str($module)->headline()->toString();

        return <<<PHP
<?php

namespace {$resourceNamespace};

use {$resourcePagesNamespace} as Pages;
use {$modelFqn};
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class {$resource} extends Resource
{
    protected static ?string \$model = {$model}::class;

    protected static string|\BackedEnum|null \$navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string \$navigationLabel = '{$navigationLabel}';

    protected static string|\UnitEnum|null \$navigationGroup = '{$navigationGroup}';

    public static function form(Schema \$schema): Schema
    {
        return \$schema->components([
            TextInput::make('name')->maxLength(255),
        ]);
    }

    public static function table(Table \$table): Table
    {
        return \$table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('name')->searchable(),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\Manage{$model}::route('/'),
        ];
    }
}

PHP;
    }

    private function buildManagePageTemplate(
        string $resourcePagesNamespace,
        string $resourceClassFqn,
        string $resource,
        string $model,
    ): string {
        return <<<PHP
<?php

namespace {$resourcePagesNamespace};

use {$resourceClassFqn};
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class Manage{$model} extends ManageRecords
{
    protected static string \$resource = {$resource}::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}

PHP;
    }
}
