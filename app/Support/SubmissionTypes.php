<?php

namespace App\Support;

use App\Models\CartOrder;
use App\Models\Quote;
use App\Models\VariationQuote;
use Illuminate\Database\Eloquent\Model;

/**
 * The customer submissions the dashboard counts and alerts on, with the
 * permission that guards each one's list. Dashboard stats and push alerts
 * both read from here so they can't disagree about who sees what.
 */
final class SubmissionTypes
{
    /**
     * @return array<string, array{label: string, model: class-string<Model>, where?: array<string, mixed>, with?: string[], permission: string, list_route: string, icon: string}>
     */
    public static function all(): array
    {
        return [
            'queries' => [
                'label' => 'Queries',
                'model' => Quote::class,
                'permission' => 'manage-queries',
                'list_route' => 'dashboard.query.index',
                'icon' => 'ri-customer-service-2-line',
            ],
            'orders' => [
                'label' => 'Orders',
                'model' => VariationQuote::class,
                // The Orders list only shows product-page quotes; count the same rows.
                'where' => ['referrer_page' => 'variation_quotes'],
                'with' => ['product'],
                'permission' => 'manage-orders',
                'list_route' => 'dashboard.orders.index',
                'icon' => 'ri-luggage-cart-line',
            ],
            'cart_orders' => [
                'label' => 'Cart Orders',
                'model' => CartOrder::class,
                'permission' => 'manage-orders',
                'list_route' => 'dashboard.cart-orders.index',
                'icon' => 'ri-shopping-cart-2-line',
            ],
        ];
    }

    /**
     * The type key for a record, or null when it isn't a tracked submission.
     */
    public static function keyFor(Model $record): ?string
    {
        foreach (self::all() as $key => $type) {
            if ($record instanceof $type['model']) {
                return $key;
            }
        }

        return null;
    }

    /**
     * Dashboard page for a single record.
     */
    public static function recordUrl(Model $record): ?string
    {
        switch (self::keyFor($record)) {
            case 'queries':
                return route('dashboard.query.view', $record->getKey());
            case 'orders':
                return route('dashboard.orders.view', $record->getKey());
            case 'cart_orders':
                return route('dashboard.cart-orders.view', $record->getKey());
        }

        return null;
    }
}
