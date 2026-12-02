<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use App\Support\MerchantFeedFilters;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use XMLWriter;

/**
 * Builds public/sitemap.xml, public/images-sitemap.xml and the two Google
 * Merchant feeds. Run from Dashboard > Generate Sitemap only: it reads the
 * whole catalog and rewrites public files.
 */
class SitemapGenerator
{
    /**
     * Google product taxonomy id for every item: "Office Supplies > Shipping
     * Supplies". Without it Google guesses from the title, so "Men Shorts
     * Packaging" was classed as clothing and flagged for missing colour,
     * gender, age group and size.
     */
    private const GOOGLE_PRODUCT_CATEGORY = '2636';

    /**
     * Sitemaps and merchant feeds.
     *
     * @return array{active: int, excluded: int, restricted: int, no_image: int, included: int}
     */
    public function generateAll(): array
    {
        $this->generateSitemap();
        $this->generateImageSitemap();

        return $this->generateMerchantFeeds();
    }

    /**
     * Only the merchant feeds, using the saved exclusion filters.
     *
     * @return array{active: int, excluded: int, restricted: int, no_image: int, included: int}
     */
    public function generateMerchantFeeds(): array
    {
        $stats = $this->generateGoogleMerchantFeed();
        $this->generateGoogleMerchantLocalFeed();

        return $stats;
    }

    private function generateSitemap(): void
    {
        $sitemap = Sitemap::create();

        foreach (['index', 'thankyou', 'blog.page', 'aboutUs', 'SecurityAndPrivacy', 'termsAndCondition', 'contactUs',
                     'allproducts', 'faq', 'search', 'allcategories', 'refundPolicy', 'shippingPolicy'] as $route) {
            $sitemap->add(
                Url::create(route($route))
                    ->setLastModificationDate(Carbon::today())
                    ->setChangeFrequency($route === 'index' ? Url::CHANGE_FREQUENCY_ALWAYS : Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }

        foreach (Product::active()->select(['slug', 'updated_at'])->get() as $item) {
            $sitemap->add($this->entry(route('page', $item->slug), $item->updated_at));
        }

        foreach (Category::active()->select(['slug', 'updated_at'])->get() as $item) {
            $sitemap->add($this->entry(route('page', $item->slug), $item->updated_at));
        }

        foreach (Blog::active()->select(['slug', 'updated_at'])->get() as $item) {
            $sitemap->add($this->entry(route('blog.detail', $item->slug), $item->updated_at));
        }

        $this->write('sitemap.xml', $sitemap->render());
    }

    private function entry(string $url, $updatedAt): Url
    {
        return Url::create($url)
            ->setLastModificationDate(new DateTime($updatedAt ?: 'now'))
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY);
    }

    private function generateImageSitemap(): void
    {
        $items = Product::with('media')->active()->select(['slug', 'updated_at', 'id', 'product_title'])->get();

        $xmlContent = '<?xml version="1.0" encoding="UTF-8"?>
        <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

        foreach ($items as $item) {
            $lastmod = $item->updated_at instanceof Carbon
                ? $item->updated_at
                : Carbon::parse($item->updated_at);

            $xmlContent .= '
               <url>
               <loc>' . htmlspecialchars(route('page', $item->slug)) . '</loc>
               <lastmod>' . $lastmod->format('Y-m-d\TH:i:sP') . '</lastmod>
               <priority>0.8</priority>
               <changefreq>monthly</changefreq>';

            foreach ($item->media as $media) {
                $xmlContent .= '
             <image:image>
             <image:loc>' . htmlspecialchars($media->getUrl()) . '</image:loc>
             <image:title>' . htmlspecialchars($item->product_title) . '</image:title>
              </image:image>';
            }

            $xmlContent .= '
              </url>';
        }

        $xmlContent .= '
         </urlset>';

        $this->write('images-sitemap.xml', $xmlContent);
    }

    /**
     * @return array{active: int, excluded: int, restricted: int, no_image: int, included: int}
     */
    private function generateGoogleMerchantFeed(): array
    {
        $currency = config('app.currency', 'USD');
        $active = Product::active()->count();

        $categoryNames = Category::pluck('name', 'id');
        $categoryParents = Category::pluck('parent_id', 'id');

        // 1) Leave out the categories and products picked on the Generate Sitemap page.
        $products = MerchantFeedFilters::apply(Product::with(['media', 'category'])->active())
            ->orderBy('id')
            ->get();

        $stats = [
            'active' => $active,
            'excluded' => $active - $products->count(),
            'restricted' => 0,
            'no_image' => 0,
            'included' => 0,
        ];

        // 2) Leave out products whose name, title, slug or meta description (the
        //    feed's description) names a restricted product. The long page copy is
        //    not checked: it often lists CBD among many industries served, and
        //    matching it dropped ~290 ordinary boxes.
        $products = $products->reject(function (Product $product) use (&$stats) {
            $restricted = MerchantFeedFilters::isRestricted(
                $product->product_name,
                $product->product_title,
                $product->slug,
                $product->meta_description
            );

            $stats['restricted'] += (int) $restricted;

            return $restricted;
        });

        $xml = new XMLWriter();
        $xml->openMemory();
        $xml->setIndent(true);
        $xml->startDocument('1.0', 'UTF-8');

        $xml->startElement('rss');
        $xml->writeAttribute('version', '2.0');
        $xml->writeAttribute('xmlns:g', 'http://base.google.com/ns/1.0');

        $xml->startElement('channel');
        $xml->writeElement('title', sys_settings('site_meta_title', config('app.name')));
        $xml->writeElement('link', config('app.url'));
        $xml->writeElement('description', 'Product feed for ' . config('app.name'));

        foreach ($products as $product) {
            $images = $this->merchantImages($product);

            if ($images->isEmpty()) {
                $stats['no_image']++;
                continue;
            }

            $description = trim(preg_replace(
                '/\s+/',
                ' ',
                strip_tags((string) ($product->description ?: $product->meta_description ?: $product->product_name))
            ));

            $xml->startElement('item');
            $xml->writeElement('g:id', (string) $product->id);
            $xml->writeElement('g:title', mb_substr($product->product_name, 0, 150));
            $xml->writeElement('g:description', mb_substr($description, 0, 5000));
            $xml->writeElement('g:link', route('page', $product->slug));
            $xml->writeElement('g:image_link', $images->first());

            foreach ($images->slice(1, 10) as $extra) {
                $xml->writeElement('g:additional_image_link', $extra);
            }

            $xml->writeElement('g:availability', 'in stock');
            $xml->writeElement('g:condition', 'new');
            // Same "From" price as the product page and its JSON-LD (App\Support\ProductPricing).
            $xml->writeElement('g:price', number_format($product->listingPrice()['from'], 2, '.', '') . ' ' . $currency);
            $xml->writeElement('g:brand', config('app.name'));
            $xml->writeElement('g:identifier_exists', 'no');
            $xml->writeElement('g:google_product_category', self::GOOGLE_PRODUCT_CATEGORY);

            // product_type: the site's own category path, e.g. "Apparel Packaging > Clothing Packaging".
            if ($category = $product->category->first()) {
                $path = [$category->name];
                $parentId = $categoryParents[$category->id] ?? 0;
                if ($parentId && isset($categoryNames[$parentId])) {
                    array_unshift($path, $categoryNames[$parentId]);
                }
                $xml->writeElement('g:product_type', mb_substr(implode(' > ', $path), 0, 750));
            }

            $xml->endElement(); // item
            $stats['included']++;
        }

        $xml->endElement(); // channel
        $xml->endElement(); // rss
        $xml->endDocument();

        $this->write('google-merchant-feed.xml', $xml->outputMemory());

        Log::info('Merchant feed generated', $stats);

        return $stats;
    }

    /**
     * Front image first, then gallery images (original files, deduplicated).
     */
    private function merchantImages(Product $product): Collection
    {
        // Only S3 images: a handful of July 2026 uploads are recorded on the local
        // disk but the files are gone, so their links would 404 at Google.
        return $product->getMedia('product_front_image')
            ->concat($product->getMedia('product_gallery'))
            ->unique('id')
            ->where('disk', 's3')
            // Drop images named after restricted products, e.g. a city page whose
            // gallery holds "Cannabis-Boxes-Clifton.png".
            ->reject(fn ($media) => MerchantFeedFilters::isRestricted($media->file_name, $media->name))
            ->map(fn ($media) => $media->getUrl())
            ->filter()
            ->values();
    }

    private function generateGoogleMerchantLocalFeed(): void
    {
        $xmlContent = '<?xml version="1.0" encoding="UTF-8"?>
         <rss xmlns:g="http://base.google.com/ns/1.0" version="2.0">
           <channel>
          ' . '<title>' . htmlspecialchars(config('app.name') . ' | Local Inventory') . '</title>
            <link>' . htmlspecialchars(config('app.url')) . '</link>
             <description>' . htmlspecialchars('Local inventory feed disabled until accurate local inventory prices are available.') . '</description>
    </channel>
</rss>';

        $this->write('google-merchant-local-feed.xml', $xmlContent);
    }

    /**
     * Write next to the target and rename over it, so Google never fetches a
     * half-written file.
     */
    private function write(string $file, string $contents): void
    {
        $path = public_path($file);
        $temporary = $path . '.' . uniqid('tmp', true);

        File::put($temporary, $contents);

        if (! @rename($temporary, $path)) {
            @unlink($temporary);

            throw new \RuntimeException("Could not write {$file}: check that public/ is writable.");
        }
    }
}
