<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Traits\RestrictsMediaToImages;

class ProductVariation extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, RestrictsMediaToImages;

    protected $fillable = [
        'product_id',
        'title',
        'specifications',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'status' => 'integer',
        'sort_order' => 'integer',
    ];

    public function registerMediaCollections(): void
    {
        $this->imageCollection('variation_image');
    }

    /**
     * Register media conversions
     */
    public function registerMediaConversions(Media $media = null): void
    {
        // No conversions - store original images as-is
    }

    /**
     * The admin's specifications table, parsed for the product page.
     *
     * The editor saves a two-column table: spec rows ("Box Style", "Box Size", "Stock:" …)
     * followed by price rows ("100 Boxes" → "$260.17 $2.60/Box").
     *
     * @return array{specs: array<int, array{0: string, 1: string}>, prices: array<int, array{qty: int, total: string, each: ?string}>, size: ?array{length: string, width: string, height: string, units: string}}
     */
    public function getSpecSheetAttribute(): array
    {
        $sheet = ['specs' => [], 'prices' => [], 'size' => null];
        $html = (string) $this->specifications;
        if (trim(strip_tags($html)) === '') {
            return $sheet;
        }

        $dom = new \DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><div>' . $html . '</div>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $clean = fn ($text) => trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", ' ', $text)));

        foreach ($dom->getElementsByTagName('tr') as $row) {
            $cells = [];
            foreach ($row->childNodes as $cell) {
                if (in_array(strtolower($cell->nodeName), ['td', 'th'], true)) {
                    $cells[] = $clean($cell->textContent);
                }
            }
            $label = rtrim($cells[0] ?? '', ': ');
            $value = $cells[1] ?? '';
            if ($label === '' || $value === '') {
                continue;
            }

            // Price rows: "100 Boxes" → "$260.17 $2.60/Box"
            if (preg_match('/^([\d,]+)\s*box(es)?$/i', $label, $qty)
                && preg_match('/^(\$\s?[\d,]+(?:\.\d+)?)\s*(?:(\$\s?[\d,]+(?:\.\d+)?)\s*\/\s*box)?/i', $value, $price)) {
                $sheet['prices'][] = [
                    'qty' => (int) str_replace(',', '', $qty[1]),
                    'total' => str_replace(' ', '', $price[1]),
                    'each' => isset($price[2]) ? str_replace(' ', '', $price[2]) : null,
                ];
                continue;
            }

            // Box size: "L: 3 in × W: 3 in × H: 3 in", "L: 8 W: 3 H: 1.5 in" or, for labels, "W: 2 in × H: 2.5 in"
            if (strcasecmp($label, 'Box Size') === 0) {
                $axes = [];
                foreach (['length' => 'L', 'width' => 'W', 'height' => 'H'] as $field => $letter) {
                    $axes[$field] = preg_match('/\b' . $letter . '\s*:\s*(\d+(?:\.\d+)?)/i', $value, $m) ? $m[1] : null;
                }
                if (count(array_filter($axes)) >= 2) {
                    $unit = preg_match('/\b(cm|mm)\b/i', $value, $m) ? strtolower($m[1]) : 'inches';
                    $sheet['size'] = $axes + ['units' => $unit];
                }
            }

            $sheet['specs'][] = [$label, $value];
        }

        return $sheet;
    }

    /**
     * Relationship with Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
