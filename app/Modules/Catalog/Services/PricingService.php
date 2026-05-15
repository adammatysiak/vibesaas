<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductPrice;
use App\Modules\Catalog\Models\ProductVariant;
use Carbon\CarbonInterface;

class PricingService
{
    public function resolve(
        Product $product,
        ?ProductVariant $variant = null,
        ?int $channelId = null,
        ?CarbonInterface $at = null,
    ): ?ProductPrice {
        $at ??= now();
        $variantId = $variant?->getKey();

        return ProductPrice::query()
            ->where('product_id', $product->getKey())
            ->when($variantId !== null, fn ($query) => $query->where('variant_id', $variantId))
            ->when($variantId === null, fn ($query) => $query->whereNull('variant_id'))
            ->when($channelId !== null, fn ($query) => $query->where('channel_id', $channelId))
            ->where('status', 'active')
            ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', $at))
            ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>=', $at))
            ->orderByDesc('starts_at')
            ->first();
    }
}
