<?php

namespace App\Modules\Catalog;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\Catalog\Models\CatalogChannel;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductPrice;
use App\Modules\Catalog\Models\ProductVariant;
use App\Modules\Catalog\Policies\CatalogModelPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'catalog';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(Product::class, CatalogModelPolicy::class);
        Gate::policy(ProductVariant::class, CatalogModelPolicy::class);
        Gate::policy(ProductPrice::class, CatalogModelPolicy::class);
        Gate::policy(CatalogChannel::class, CatalogModelPolicy::class);
    }
}
