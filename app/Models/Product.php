<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;
use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\SchemaOrg\ItemAvailability;
use Spatie\SchemaOrg\OfferItemCondition;
use Spatie\SchemaOrg\Schema;
use App\Support\ProductPricing;
use App\Traits\RestrictsMediaToImages;

class Product extends Model implements HasMedia
{
    use HasFactory,
        InteractsWithMedia,
        RestrictsMediaToImages,
        Sluggable;



    protected $fillable = ['title'];
    public $timestamps = FALSE;

    protected $casts = [
        'price_from' => 'decimal:2',
    ];

    /**
     * The "From" price shown on the page, in the JSON-LD and in the Merchant feed.
     *
     * @return array{from: float, source: string}
     */
    public function listingPrice(): array
    {
        return ProductPricing::forProduct($this);
    }

    public function registerMediaCollections(): void
    {
        $this->imageCollection('product_front_image');
        $this->imageCollection('product_back_image');
        $this->imageCollection('product_gallery');
        $this->imageCollection('client_stories');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        // nonOptimized(): the optimizer chain shells out via proc_open, which the host disables.

        $this->addMediaConversion('s')
            ->fit(Manipulations::FIT_CONTAIN, 280, 280)
            ->nonQueued()
            ->nonOptimized()
            ->format('webp')
            ->quality(100);


        $this->addMediaConversion('l')
            ->fit(Manipulations::FIT_CONTAIN, 590, 590)
            ->nonQueued()
            ->nonOptimized()
            ->format('webp')
            ->quality(100);
    }

    public function getMainMedia($second = false, $collection = 'product_gallery')
    {
        $media = $this->getMedia('product_gallery');

        if ($second) {
            $secondMedia = $media->skip(1)->first();
            if ($secondMedia) {
                return (object) [
                    'webp' => $secondMedia->getUrl('l'),
                    'name' => $secondMedia->name
                ];
            }
        }


        $mainMedia = $media->first();
        if ($mainMedia) {
            return (object) [
                'webp' => $mainMedia->getUrl('l'),
                'name' => $mainMedia->name
            ];
        }


    }


    public function getSchemaOrgAttribute()
    {
        $image = asset('og_image.jpeg');

        foreach ($this->getMedia('product_front_image') as $media) {
            $image = $media->getUrl('l');
        }


        $schema = Schema::product()
            ->identifier(route('page', $this->slug))
            ->name($this->product_name)
            ->image($image)
            ->description($this->meta_description)
            ->brand(Schema::brand()->name(config('app.name')))
            ->sku($this->product_name . '_' . $this->id)
            ->mpn("mpn_{$this->id}")
            // Same price as the page and the Merchant feed (ProductPricing).
            ->offers(
                Schema::offer()
                    ->url(route('page', $this->slug))
                    ->price(ProductPricing::decimal($this->listingPrice()['from']))
                    ->priceCurrency(ProductPricing::CURRENCY)
                    ->availability(ItemAvailability::InStock)
                    ->itemCondition(OfferItemCondition::NewCondition)
            );

        return $schema;
    }


    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'product_name'
            ]
        ];
    }
    public function category()
    {
        return $this->belongsToMany(Category::class, 'category_product', 'product_id', 'category_id');
    }
    public function variations()
    {
        return $this->hasMany(ProductVariation::class)->orderBy('sort_order');
    }

       public function clientStoriesResolved(): array
    {
        $stories = json_decode($this->client_story, true) ?: [];
        $mediaById = $this->getMedia('client_stories')->keyBy('id');
     
        return array_map(function ($story) use ($mediaById) {
            $mediaId = $story['media_id'] ?? null;
            $media = $mediaId ? $mediaById->get($mediaId) : null;

 //dd($mediaId,$media,$story);
            // Older stories keep a plain path ("client_stories/x.jpg"): local until migrated, then S3.
            $image = $media
                ? $media->getUrl()
                : upload_url($story['image'] ?? null);
                
            return [
                'description' => $story['description'] ?? '',
                'media_id' => $mediaId,
                'image' => $image,
            ];
        }, $stories);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }


    public function scopeActive($query)
    {
        $query->where('status', 1);
    }

    public function scopeDisplayHomepage($query)
    {
        $query->where('display_homepage', 1);
    }

    public function scopeByIndustry($query)
    {
        $query->where('by_industry', 1);
    }

    public function scopeByStyle($query)
    {
        $query->where('by_style', 1);
    }

    public function scopeByMaterial($query)
    {
        $query->where('by_material', 1);
    }




}
