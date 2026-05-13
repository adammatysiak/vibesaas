<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ObservabilityServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        config()->set('telescope.enabled', app()->environment(['local', 'development']));
        config()->set('pulse.enabled', app()->environment('production'));
    }
}
