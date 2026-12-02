<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Which products stay out of the Google Merchant feed (Dashboard > Generate Sitemap).
 *
 * An admin picks categories and products to exclude. A product is left out when
 * it is picked itself, or when it sits in a picked category or any of that
 * category's sub categories. The selection is saved in the settings table under
 * "merchant_feed_filters" and reused on every generation.
 *
 * On top of that, a fixed word guard always drops products and images that name
 * something Google Shopping refuses (CBD, vapes, tobacco...), so a restricted
 * item placed in an ordinary category cannot slip into the feed.
 */
class MerchantFeedFilters
{
    public const SETTING_KEY = 'merchant_feed_filters';

    /**
     * Pre-selected until the filters are first saved: the categories the feed
     * excluded in code before this page existed, so the first generation after
     * deploy leaves out the same products.
     */
    private const INITIAL_CATEGORY_SLUGS = [
        'cbd-boxes',
        'cigarette-boxes',
        'pre-roll-packaging',
        'custom-cannabis-packaging',
        'delta-8-packaging',
    ];

    /**
     * Whole words only, so "Foldable" (dab) or "Hempstead" (hemp) are not caught.
     */
    private const RESTRICTED_PATTERN = '/\\b('
        . 'cbd|thc|delta|cannabis|marijuana|marihuana|hemp|weed|kush|kratom|dispensary'
        . '|vapes?|vaping|vaporizers?|e[\\s-]?liquids?|e[\\s-]?juices?|tinctures?'
        . '|tobacco|cigars?|cigarettes?|cigarillos?|nicotine|hookahs?|shisha'
        . '|pre[\\s-]?rolls?|joints?|blunts?|dabs?|rolling[\\s-]papers?'
        . '|hash|bidis?|shrooms?|psilocybin|mushroom[\\s-]chocolates?|concentrates?'
        // cannabis retail weights: 3.5g, 7 gram, 14g, 28 grams, half ounce, eighth
        . '|(?:3\\.5|7|14|28)\\s?(?:g|grams?)|half[\\s-]ounce|eighths?'
        . ')\\b/i';

    /**
     * The saved selection, or the initial one if nothing has been saved yet.
     *
     * @return array{exclude_category_ids: array<int, int>, exclude_product_ids: array<int, int>}
     */
    public static function current(): array
    {
        $saved = sys_settings(self::SETTING_KEY);

        if (! is_array($saved)) {
            return [
                'exclude_category_ids' => self::ids(Category::whereIn('slug', self::INITIAL_CATEGORY_SLUGS)->pluck('id')->all()),
                'exclude_product_ids' => [],
            ];
        }

        return [
            'exclude_category_ids' => self::ids($saved['exclude_category_ids'] ?? []),
            'exclude_product_ids' => self::ids($saved['exclude_product_ids'] ?? []),
        ];
    }

    /**
     * Whether an admin has saved a selection (false = still the initial one).
     */
    public static function isSaved(): bool
    {
        return is_array(sys_settings(self::SETTING_KEY));
    }

    /**
     * Save the selection. Ids that no longer exist are dropped.
     *
     * @param  array<int, mixed>  $categoryIds
     * @param  array<int, mixed>  $productIds
     */
    public static function save(array $categoryIds, array $productIds): void
    {
        $categoryIds = self::ids($categoryIds);
        $productIds = self::ids($productIds);

        $setting = Setting::firstOrNew(['key' => self::SETTING_KEY]);
        $setting->value = json_encode([
            'exclude_category_ids' => $categoryIds ? self::ids(Category::whereIn('id', $categoryIds)->pluck('id')->all()) : [],
            'exclude_product_ids' => $productIds ? self::ids(Product::whereIn('id', $productIds)->pluck('id')->all()) : [],
        ]);
        $setting->save();

        Cache::forget('sys_settings');
    }

    /**
     * Narrow a product query to the products the selection keeps in the feed.
     *
     * @param  array{exclude_category_ids: array<int, int>, exclude_product_ids: array<int, int>}|null  $filters
     */
    public static function apply(Builder $query, ?array $filters = null): Builder
    {
        $filters ??= self::current();
        $categoryIds = self::withSubCategories($filters['exclude_category_ids']);
        $productIds = $filters['exclude_product_ids'];

        return $query
            ->when($categoryIds !== [], fn (Builder $q) => $q->whereDoesntHave(
                'category',
                fn (Builder $c) => $c->whereIn('categories.id', $categoryIds)
            ))
            ->when($productIds !== [], fn (Builder $q) => $q->whereNotIn('products.id', $productIds));
    }

    /**
     * The given categories plus every category beneath them.
     *
     * @param  array<int, int>  $categoryIds
     * @return array<int, int>
     */
    public static function withSubCategories(array $categoryIds): array
    {
        $ids = self::ids($categoryIds);

        if ($ids === []) {
            return [];
        }

        $parents = Category::pluck('parent_id', 'id');

        do {
            $before = count($ids);

            foreach ($parents as $id => $parentId) {
                if (in_array((int) $parentId, $ids, true) && ! in_array((int) $id, $ids, true)) {
                    $ids[] = (int) $id;
                }
            }
        } while (count($ids) > $before);

        return $ids;
    }

    /**
     * Every category as a select option in tree order ("Parent", "— Child"),
     * with how many active products selecting it leaves out (sub categories included).
     *
     * @return array<int, string>
     */
    public static function categoryOptions(): array
    {
        $categories = Category::orderBy('name')->get(['id', 'name', 'title', 'parent_id', 'status']);
        $children = $categories->groupBy(fn (Category $category) => (int) $category->parent_id);
        $productIds = DB::table('category_product')
            ->join('products', 'products.id', '=', 'category_product.product_id')
            ->where('products.status', 1)
            ->get(['category_product.category_id', 'category_product.product_id'])
            ->groupBy('category_id')
            ->map(fn ($rows) => $rows->pluck('product_id')->all());

        $subtreeProducts = function (int $id, array $seen = []) use (&$subtreeProducts, $children, $productIds): array {
            if (in_array($id, $seen, true)) {
                return []; // a parent loop in the data
            }

            $ids = $productIds->get($id, []);

            foreach ($children->get($id, []) as $child) {
                $ids = array_merge($ids, $subtreeProducts((int) $child->id, [...$seen, $id]));
            }

            return array_unique($ids);
        };

        $options = [];

        $add = function (Category $category, int $depth) use (&$add, &$options, $children, $subtreeProducts): void {
            if (isset($options[$category->id])) {
                return; // a parent loop in the data
            }

            $count = count($subtreeProducts((int) $category->id));

            $options[$category->id] = str_repeat('— ', $depth)
                . ($category->name ?: $category->title)
                . ' (' . number_format($count) . ' ' . ($count === 1 ? 'product' : 'products') . ')'
                . ($category->status ? '' : ' · inactive');

            foreach ($children->get((int) $category->id, []) as $child) {
                $add($child, $depth + 1);
            }
        };

        foreach ($children->get(0, []) as $category) {
            $add($category, 0);
        }

        // Categories whose parent is missing would otherwise never be offered.
        foreach ($categories as $category) {
            $add($category, 0);
        }

        return $options;
    }

    /**
     * True when any of the texts names a product Google Shopping refuses.
     * Slugs and file names use hyphens/underscores, so those are read as spaces.
     */
    public static function isRestricted(?string ...$texts): bool
    {
        $text = str_replace(['-', '_'], ' ', implode(' ', array_filter($texts)));

        return (bool) preg_match(self::RESTRICTED_PATTERN, $text);
    }

    /**
     * @param  array<int, mixed>  $values
     * @return array<int, int>
     */
    private static function ids(array $values): array
    {
        return array_values(array_unique(array_filter(array_map('intval', $values), fn (int $id) => $id > 0)));
    }
}
