<?php

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


if (! function_exists('sys_settings')) {
    /**
     * @param $key
     * @param null $default
     * @return mixed
     */
    function sys_settings($key, $default = null)
    {
        $settings = Cache::remember('sys_settings', 1800, function () {
            return Setting::all()->pluck('value', 'key');
        });

        $value = $settings->get($key) ?? $default;

        return is_json($value) ? json_decode($value, true) : $value;
    }
}
if (! function_exists('is_json')) {
    /**
     * check json value
     * @param $string, $decoded
     */
    function is_json($string, $decoded = false)
    {
        if (is_array($string)) {
            return false;
        }
        json_decode($string);
        $check = (json_last_error() == JSON_ERROR_NONE);

        if ($decoded && $check) {
            return json_decode($string);
        }

        return $check;
    }
}

if (! function_exists('clear_response_cache')) {
    function clear_response_cache(): void
    {
        if (app()->bound('responsecache')) {
            app('responsecache')->clear();
        }
    }
}

if (! function_exists('merchant_contact_email')) {
    function merchant_contact_email(): string
    {
        return (string) sys_settings('email', 'info@customboxeszone.com');
    }
}

if (! function_exists('merchant_contact_phone')) {
    function merchant_contact_phone(): string
    {
        return (string) sys_settings('phone', '(800) 203-6657');
    }
}

if (! function_exists('business_addresses')) {
    /**
     * Business addresses from Dashboard > Settings (Address 1-3), in order,
     * leaving out the ones that are empty.
     */
    function business_addresses(): array
    {
        $addresses = array_map(fn ($key) => trim((string) sys_settings($key)), ['address', 'address_2', 'address_3']);

        return array_values(array_filter($addresses, 'strlen'));
    }
}

if (! function_exists('merchant_policy_content')) {
    function merchant_policy_content(string $key, string $fallback = ''): string
    {
        $content = (string) sys_settings($key, $fallback);
        $contact = merchant_contact_email() . ' or ' . merchant_contact_phone();

        return str_replace(
            ['[Insert Email/Phone]', '[Insert Email]', '[Insert Phone]'],
            [$contact, merchant_contact_email(), merchant_contact_phone()],
            $content
        );
    }
}

if (! function_exists('store_artwork_upload')) {
    /**
     * Store a customer artwork upload on S3.
     *
     * The "mimes" validation rule only sniffs file content, so a JPEG/PHP
     * polyglot named "x.pht" passes it. Never reuse the client's extension
     * unless it is on this allow-list, and never reuse the client's filename.
     *
     * @return string|null Path on S3 (e.g. "artwork/abc.jpg"), or null if rejected.
     */
    function store_artwork_upload(UploadedFile $file, string $directory = 'artwork'): ?string
    {
        $allowed = ['jpeg', 'jpg', 'jfif', 'png', 'gif', 'webp', 'pdf', 'ai', 'psd', 'cdr', 'svg'];
        $extension = strtolower($file->getClientOriginalExtension());

        if (! in_array($extension, $allowed, true)) {
            return null;
        }

        $options = ['disk' => 's3'];

        // An SVG opened straight from the bucket must not run scripts.
        if ($extension === 'svg') {
            $options['ContentDisposition'] = 'attachment';
        }

        $path = $file->storeAs($directory, Str::random(40) . '.' . $extension, $options);

        // Livewire's storeAs() returns the path even when the S3 write failed,
        // which left quotes pointing at artwork that was never saved.
        if (! $path || ! Storage::disk('s3')->exists($path)) {
            Log::error('Artwork upload to S3 failed', ['path' => $path, 'original_name' => $file->getClientOriginalName()]);

            return null;
        }

        return $path;
    }
}

if (! function_exists('upload_url')) {
    /**
     * Public URL for an uploaded file stored by relative path ("artwork/abc.jpg",
     * "client_stories/xyz.webp", "editor-images/...").
     *
     * New uploads live on S3. Folders that `php artisan uploads:migrate-to-s3`
     * has confirmed complete (the "uploads_on_s3" setting) always link to S3.
     * For any other folder a file still present in storage/app/public is
     * served from there, since it may not have been copied yet.
     */
    function upload_url(?string $path): string
    {
        if (! $path) {
            return '';
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $path = ltrim($path, '/');

        $folder = strtok($path, '/');

        if (in_array($folder, (array) sys_settings('uploads_on_s3', []), true) || ! Storage::disk('public')->exists($path)) {
            return Storage::disk('s3')->url($path);
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('versioned_asset')) {
    /**
     * asset() with the file's modification time appended, so a re-uploaded
     * stylesheet or script is fetched fresh past Cloudflare and browser caches.
     */
    function versioned_asset(string $path): string
    {
        $file = public_path($path);

        return asset($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}

if (! function_exists('blank_image_src')) {
    /**
     * A 1×1 transparent GIF, used as the placeholder src of images whose real
     * URL is set later from data-defer-src (site.js initDeferredImages).
     */
    function blank_image_src(): string
    {
        return 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
    }
}

if (! function_exists('default_faqs')) {
    /**
     * The general FAQs shown on the homepage and on product pages that have
     * no FAQs of their own. Each item: ['question' => ..., 'answer' => ...].
     */
    function default_faqs(): array
    {
        return [
                [
                    'question' => 'How to Calculate or Measure the Sizes Boxes?',
                    'answer' => 'To measure the size of your Boxes, follow these steps: Diameter: Measure the circular width of the box from one edge to the opposite edge. Height: Measure from the bottom of the box to the top.'
                ],
                [
                    'question' => 'What is Your Standard Turnaround Time?',
                    'answer' => 'Our standard production turnaround time is 8 to 12 business days after final design approval. This includes printing, die-cutting, and finishing processes. Shipping times may vary based on your location.'
                ],
                [
                    'question' => 'What is Your Urgent Turnaround Time?',
                    'answer' => 'For urgent orders, we offer rush production with a 4 to 6 business days turnaround. If you need expedited delivery, let us know at the time of ordering, and we’ll prioritize your request.'
                ],
                [
                    'question' => 'How Many Colors Can I Print on My Boxes?',
                    'answer' => 'We offer full-color CMYK and PMS printing, meaning you can print as many colors as you like without limitations. Whether you want a single-color minimalist look or a vibrant, multi-color design, we have advanced printing technology to bring your vision to life.'
                ],
                [
                    'question' => 'What is the Maximum Order You Can Process Per Month?',
                    'answer' => 'We can handle bulk orders efficiently, processing up to 500,000+ Boxes per month. Whether you need a small batch or a large-scale production run, we have the capacity and resources to meet your demands.'
                ],
                [
                    'question' => 'Where is Your Packaging Manufactured?',
                    'answer' => 'Our Boxes are proudly manufactured in our state-of-the-art production facility, located in the USA, UK and Middle East.'
                ],
                [
                    'question' => 'How Can I Order a Physical Sample Before Placing a Mass Order?',
                    'answer' => 'We offer physical samples for bulk orders so you can check the quality, size, and design before placing a bulk order.'
                ],
                [
                    'question' => 'How Does Your Design Team Help with My Project?',
                    'answer' => 'Our expert in-house design team provides 100% free design support to bring your packaging ideas to life.'
                ],
                [
                    'question' => 'How Can I Review the Box Before It Is Printed?',
                    'answer' => 'Before printing, we provide a 3D digital proof (mockup) or a physical sample (upon request). This ensures you can review every detail—colors, design alignment, and overall look—before final production. We only proceed once you approve the design.'
                ]
        ];
    }
}

if (! function_exists('clean_editor_html')) {
    /**
     * Tidy HTML saved by the admin editor for display: drop the literal "\n"
     * sequences it stores between tags and turn **markdown bold** into <strong>.
     */
    function clean_editor_html(?string $html): string
    {
        $html = str_replace(['\r\n', '\n'], '', (string) $html);

        return preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $html);
    }
}
