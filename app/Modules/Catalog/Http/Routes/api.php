<?php

use App\Modules\Catalog\Models\CatalogChannel;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductVariant;
use App\Modules\Catalog\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/catalog')->group(function (): void {
    Route::get('/products', fn () => Product::query()->latest('id')->paginate(25))->name('api.catalog.products.index');
    Route::get('/variants', fn () => ProductVariant::query()->latest('id')->paginate(25))->name('api.catalog.variants.index');
    Route::get('/channels', fn () => CatalogChannel::query()->latest('id')->get())->name('api.catalog.channels.index');

    Route::post('/prices/resolve', function (Request $request, PricingService $pricing) {
        $payload = $request->validate([
            'product_id' => ['required', 'integer'],
            'variant_id' => ['nullable', 'integer'],
            'channel_id' => ['nullable', 'integer'],
        ]);

        $product = Product::query()->findOrFail((int) $payload['product_id']);
        $variant = isset($payload['variant_id'])
            ? ProductVariant::query()->findOrFail((int) $payload['variant_id'])
            : null;

        $price = $pricing->resolve($product, $variant, $payload['channel_id'] ?? null);

        return response()->json(['data' => $price]);
    })->name('api.catalog.prices.resolve');
});
