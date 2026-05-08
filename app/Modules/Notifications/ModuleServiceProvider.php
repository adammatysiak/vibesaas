<?php

namespace App\Modules\Notifications;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        foreach (['api', 'web', 'portal'] as $surface) {
            $file = __DIR__."/Http/Routes/{$surface}.php";
            if (is_file($file)) {
                Route::middleware($surface === 'api' ? ['api'] : ['web'])->group($file);
            }
        }
    }
}
