<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\SitemapGenerator;
use App\Support\MerchantFeedFilters;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Dashboard > Generate Sitemap: rebuild the sitemaps, and choose which
 * categories and products stay out of the Google Merchant feed.
 */
class SitemapController extends Controller
{
    private const SITEMAP_FILES = [
        ['label' => 'Sitemap', 'description' => 'Pages, products, categories and blog posts.', 'file' => 'sitemap.xml'],
        ['label' => 'Image Sitemap', 'description' => 'Product images for Google Image search.', 'file' => 'images-sitemap.xml'],
    ];

    private const FEED_FILES = [
        ['label' => 'Google Merchant Feed', 'description' => 'Product feed for Google Merchant Center.', 'file' => 'google-merchant-feed.xml'],
        ['label' => 'Google Local Merchant Feed', 'description' => 'Local inventory feed (kept empty for now).', 'file' => 'google-merchant-local-feed.xml'],
    ];

    public function index()
    {
        $filters = MerchantFeedFilters::current();
        $active = Product::active()->count();

        return view('backend.pages.sitemap.index', [
            'sitemapFiles' => $this->files(self::SITEMAP_FILES),
            'feedFiles' => $this->files(self::FEED_FILES),
            'categoryOptions' => MerchantFeedFilters::categoryOptions(),
            'selectedCategoryIds' => $filters['exclude_category_ids'],
            'selectedProducts' => Product::whereIn('id', $filters['exclude_product_ids'])
                ->orderBy('product_name')
                ->get(['id', 'product_name', 'product_title', 'status']),
            'filtersSaved' => MerchantFeedFilters::isSaved(),
            'activeProducts' => $active,
            'excludedProducts' => $active - MerchantFeedFilters::apply(Product::active(), $filters)->count(),
        ]);
    }

    /**
     * Sitemaps plus merchant feeds, with the saved exclusion filters.
     */
    public function generate(SitemapGenerator $generator): RedirectResponse
    {
        try {
            $stats = $generator->generateAll();
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Sitemap generation failed: ' . e($e->getMessage()));
        }

        return back()->with('success', 'Sitemaps and merchant feeds generated. ' . $this->feedSummary($stats));
    }

    /**
     * Save the exclusion filters, then rebuild only the merchant feeds.
     */
    public function merchantFeed(Request $request, SitemapGenerator $generator): RedirectResponse
    {
        $data = $request->validate([
            'exclude_category_ids' => ['nullable', 'array'],
            'exclude_category_ids.*' => ['integer'],
            'exclude_product_ids' => ['nullable', 'array'],
            'exclude_product_ids.*' => ['integer'],
        ], [], [
            'exclude_category_ids.*' => 'selected category',
            'exclude_product_ids.*' => 'selected product',
        ]);

        MerchantFeedFilters::save($data['exclude_category_ids'] ?? [], $data['exclude_product_ids'] ?? []);

        try {
            $stats = $generator->generateMerchantFeeds();
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Selection saved, but the merchant feed failed: ' . e($e->getMessage()));
        }

        return back()->with('success', 'Selection saved and merchant feeds generated. ' . $this->feedSummary($stats));
    }

    /**
     * Product search for the "Exclude products" picker (select2 AJAX format).
     */
    public function products(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));
        $like = '%' . addcslashes($term, '%_\\') . '%';

        $products = Product::query()
            ->when($term !== '', fn ($query) => $query->where(function ($query) use ($term, $like) {
                $query->where('product_name', 'like', $like)
                    ->orWhere('product_title', 'like', $like)
                    ->orWhere('slug', 'like', $like);

                if (ctype_digit($term)) {
                    $query->orWhere('id', (int) $term);
                }
            }))
            ->orderBy('product_name')
            ->limit(30)
            ->get(['id', 'product_name', 'product_title', 'status']);

        return response()->json([
            'results' => $products->map(fn (Product $product) => [
                'id' => $product->id,
                'text' => self::productLabel($product),
            ]),
        ]);
    }

    public static function productLabel(Product $product): string
    {
        return ($product->product_name ?: $product->product_title) . ' (#' . $product->id . ')'
            . ($product->status ? '' : ' · inactive');
    }

    /**
     * @param  array{active: int, excluded: int, restricted: int, no_image: int, included: int}  $stats
     */
    private function feedSummary(array $stats): string
    {
        return sprintf(
            '%s of %s active products are in the feed. Left out: %s by your selection, %s by the restricted-word guard, %s without an image.',
            number_format($stats['included']),
            number_format($stats['active']),
            number_format($stats['excluded']),
            number_format($stats['restricted']),
            number_format($stats['no_image'])
        );
    }

    /**
     * @param  array<int, array{label: string, description: string, file: string}>  $files
     * @return array<int, array{label: string, description: string, file: string, url: string, exists: bool, updated_at: ?string}>
     */
    private function files(array $files): array
    {
        return array_map(function (array $item): array {
            $path = public_path($item['file']);
            $exists = is_file($path);

            return $item + [
                'url' => asset($item['file']),
                'exists' => $exists,
                'updated_at' => $exists ? Carbon::createFromTimestamp(filemtime($path))->diffForHumans() : null,
            ];
        }, $files);
    }
}
