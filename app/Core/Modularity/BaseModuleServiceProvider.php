<?php

namespace App\Core\Modularity;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

abstract class BaseModuleServiceProvider extends ServiceProvider
{
    /** Module id (lowercase, e.g. "crm"). */
    abstract public function id(): string;

    public function boot(): void
    {
        $base = $this->modulePath();

        if (is_dir($base.'/Database/Migrations')) {
            $this->loadMigrationsFrom($base.'/Database/Migrations');
        }

        if (is_dir($base.'/lang')) {
            $this->loadTranslationsFrom($base.'/lang', $this->id());
        }

        if (is_dir($base.'/resources/views')) {
            $this->loadViewsFrom($base.'/resources/views', $this->id());
        }

        $permissionsFile = $base.'/Permissions/permissions.php';
        if (is_file($permissionsFile)) {
            $this->mergeConfigFrom($permissionsFile, "vibesaas.permissions.{$this->id()}");
        }

        $this->registerRoutes($base);
    }

    protected function modulePath(): string
    {
        $reflector = new \ReflectionClass(static::class);
        $file = $reflector->getFileName();
        if (! is_string($file)) {
            throw new \RuntimeException('Unable to resolve module service provider path.');
        }

        return dirname($file);
    }

    protected function registerRoutes(string $base): void
    {
        $surfaces = [
            'api' => ['api'],
            'web' => ['web'],
            'portal' => ['web'],
        ];

        foreach ($surfaces as $surface => $middleware) {
            $file = "{$base}/Http/Routes/{$surface}.php";
            if (is_file($file)) {
                Route::middleware($middleware)->group($file);
            }
        }
    }
}
