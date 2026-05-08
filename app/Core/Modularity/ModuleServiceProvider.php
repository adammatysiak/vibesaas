<?php

namespace App\Core\Modularity;

use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ModuleManager::class);
    }

    public function boot(ModuleManager $modules): void
    {
        foreach ($modules->all() as $module) {
            $provider = 'App\\Modules\\'.str($module->id)->studly().'\\ModuleServiceProvider';
            if (class_exists($provider)) {
                $this->app->register($provider);
            }
        }
    }
}
