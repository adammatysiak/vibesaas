<?php

namespace App\Modules\Auth;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\Auth\Models\MagicLoginToken;
use App\Modules\Auth\Policies\MagicLoginTokenPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'auth';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(MagicLoginToken::class, MagicLoginTokenPolicy::class);
    }
}
