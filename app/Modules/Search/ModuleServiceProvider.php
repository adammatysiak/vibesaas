<?php

namespace App\Modules\Search;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\Search\Models\EmbeddedDocument;
use App\Modules\Search\Policies\EmbeddedDocumentPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'search';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(EmbeddedDocument::class, EmbeddedDocumentPolicy::class);
    }
}
