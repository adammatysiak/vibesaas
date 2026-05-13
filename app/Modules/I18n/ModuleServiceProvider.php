<?php

namespace App\Modules\I18n;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\I18n\Models\TranslationReview;
use App\Modules\I18n\Policies\I18nModelPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'i18n';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(TranslationReview::class, I18nModelPolicy::class);
    }
}
