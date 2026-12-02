<?php

namespace App\Support;

use App\Models\Product;

/**
 * The one place that decides a product's "From" price. The product page, the
 * Product JSON-LD and the Google Merchant feed all read it, so they always show
 * the same number (Merchant Center rejects items whose landing page price
 * differs from the feed).
 *
 * 1. The product's own price (Products > Edit > Starting price).
 * 2. Otherwise the store's default starting price (Settings > Default product price).
 */
class ProductPricing
{
    public const CURRENCY = 'USD';

    /** Used until a default starting price is saved in Settings. */
    private const FALLBACK_PRICE = 0.80;

    /**
     * @return array{from: float, source: string} source is "product" or "default"
     */
    public static function forProduct(Product $product): array
    {
        $own = (float) $product->price_from;

        if ($own > 0) {
            return ['from' => round($own, 2), 'source' => 'product'];
        }

        return ['from' => self::defaultPrice(), 'source' => 'default'];
    }

    /**
     * The default starting price from Settings. "default_price_min" is the
     * earlier minimum of a min-max range, kept as a fallback so a saved value
     * carries over.
     */
    public static function defaultPrice(): float
    {
        foreach (['default_price', 'default_price_min'] as $key) {
            $price = (float) sys_settings($key);

            if ($price > 0) {
                return round($price, 2);
            }
        }

        return self::FALLBACK_PRICE;
    }

    /** "$0.89" for the page. */
    public static function format(float $amount): string
    {
        return '$' . number_format($amount, 2);
    }

    /** "0.89" for structured data and the feed. */
    public static function decimal(float $amount): string
    {
        return number_format($amount, 2, '.', '');
    }
}
