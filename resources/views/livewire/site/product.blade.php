{{-- Product detail page. Rendered by PageRenderer. --}}
@php
    $eyebrow = 'font-mono text-eyebrow uppercase';
    $category = $product->category[0] ?? null;
    $name = $product->product_title ?: $product->product_name;
    $rating = (float) ($overallRating ?: 4.3);
    // Same price as the JSON-LD offer and the Google Merchant feed (App\Support\ProductPricing).
    $price = $product->listingPrice();

    $gallery = $product->getMedia('product_gallery');
    if ($gallery->isEmpty()) {
        $gallery = $product->getMedia('product_back_image')->merge($product->getMedia('product_front_image'));
    }

    $faqs = array_values(array_filter((array) $productFaqs, fn ($f) => filled($f['question'] ?? null) && filled($f['answer'] ?? null)));
    $faqs = count($faqs) ? $faqs : default_faqs();

    $stories = array_values(array_filter($clientStories ?: [], fn ($s) => ! empty($s['description']) || ! empty($s['image'])));

    $crumbs = [['Home', route('index')], ['Box by industry', route('allcategories')]];
    if ($mainCategory) {
        $crumbs[] = [$mainCategory->name, route('page', $mainCategory->slug)];
    }
    if ($category) {
        $crumbs[] = [$category->name, route('page', $category->slug)];
    }
    $crumbs[] = [$product->product_name, null];
@endphp
<div>
    {{-- ===================== GALLERY + ORDER BOX ===================== --}}
    <section class="relative bg-paper">
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[420px] bg-linear-to-b from-paper-alt to-paper"></div>
        <div class="mx-auto max-w-site px-4 pb-14 pt-6 sm:px-6 lg:pb-20">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] leading-5 text-ink-muted">
                    @foreach ($crumbs as $i => [$label, $url])
                        <li class="inline-flex items-center gap-2">
                            @if ($i > 0)<x-site.icon name="chevron-right" :size="14" class="text-line-input" />@endif
                            @if ($url && ! $loop->last)
                                <a href="{{ $url }}" class="text-ink-muted no-underline hover:text-navy hover:underline">{{ $label }}</a>
                            @else
                                <span aria-current="page" class="font-medium text-ink">{{ $label }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>

            <div class="mt-6 grid gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,520px)] lg:gap-14 xl:gap-16">
                {{-- Gallery: swipe on touch, thumbnails, hover zoom on desktop (site.js [data-gallery]) --}}
                <div class="min-w-0 lg:sticky lg:top-28 lg:self-start" data-gallery>
                    <div class="relative overflow-hidden rounded-lg bg-paper-alt ring-1 ring-line">
                        <div class="scrollbar-none flex snap-x snap-mandatory overflow-x-auto" tabindex="0" role="region" aria-label="Product photos" data-gallery-track>
                            @forelse ($gallery as $i => $media)
                                <figure class="relative aspect-square w-full shrink-0 snap-center overflow-hidden" data-zoom data-zoom-src="{{ $media->getUrl() }}">
                                    {{-- Only the first photo loads up front (it is the LCP); the rest get their src after page load (site.js initDeferredImages). --}}
                                    <img @if ($i === 0) src="{{ $media->getUrl('l') }}" loading="eager" fetchpriority="high" @else src="{{ blank_image_src() }}" data-defer-src="{{ $media->getUrl('l') }}" loading="lazy" @endif
                                         alt="{{ $media->name ?: $name . ' photo ' . ($i + 1) }}" width="590" height="590" decoding="async"
                                         class="size-full object-contain transition-transform duration-200 ease-out">
                                </figure>
                            @empty
                                <figure class="grid aspect-square w-full shrink-0 place-items-center">
                                    <x-site.icon name="package" :size="80" :stroke="1" class="text-line-input" />
                                </figure>
                            @endforelse
                        </div>
                        @if ($gallery->count() > 1)
                            <button type="button" class="absolute left-3 top-1/2 inline-grid size-11 -translate-y-1/2 cursor-pointer place-items-center rounded-full bg-white/90 text-ink shadow-raise ring-1 ring-black/5 backdrop-blur transition hover:bg-white disabled:opacity-0" aria-label="Previous photo" data-gallery-prev><x-site.icon name="chevron-left" /></button>
                            <button type="button" class="absolute right-3 top-1/2 inline-grid size-11 -translate-y-1/2 cursor-pointer place-items-center rounded-full bg-white/90 text-ink shadow-raise ring-1 ring-black/5 backdrop-blur transition hover:bg-white disabled:opacity-0" aria-label="Next photo" data-gallery-next><x-site.icon name="chevron-right" /></button>
                            <span class="absolute bottom-3 right-3 rounded-full bg-navy-deep/80 px-2.5 py-1 font-mono text-[12px] leading-4 font-medium text-white backdrop-blur" aria-live="polite" data-gallery-count>1 / {{ $gallery->count() }}</span>
                        @endif
                        <span class="pointer-events-none absolute left-3 top-3 hidden items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-1 text-[12px] leading-4 font-medium text-ink-muted shadow-raise lg:inline-flex" aria-hidden="true">
                            <x-site.icon name="search" :size="13" />Hover to zoom
                        </span>
                    </div>
                    @if ($gallery->count() > 1)
                        <div class="mt-3 grid grid-cols-5 gap-2 sm:gap-3">
                            @foreach ($gallery->take(5) as $i => $media)
                                <button type="button" data-gallery-thumb="{{ $i }}" aria-label="Show photo {{ $i + 1 }}" @if ($i === 0) aria-current="true" @endif
                                        class="aspect-square cursor-pointer overflow-hidden rounded-md bg-paper-alt opacity-70 ring-1 ring-line transition hover:opacity-100 aria-[current=true]:opacity-100 aria-[current=true]:ring-2 aria-[current=true]:ring-navy">
                                    <img src="{{ blank_image_src() }}" data-defer-src="{{ $media->getUrl('s') }}" alt="" width="120" height="120" loading="lazy" decoding="async" class="size-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Title, rating, summary and the order box --}}
                <div class="flex min-w-0 flex-col gap-5">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($category)
                            <a href="{{ route('page', $category->slug) }}" class="inline-flex items-center rounded-full bg-orange-tint px-3 py-1 text-[13px] leading-5 font-semibold text-orange-ink no-underline hover:bg-orange hover:text-on-orange">{{ $category->name }}</a>
                        @endif
                        <button type="button" data-scroll-to="reviews" class="inline-flex cursor-pointer items-center gap-1.5 rounded-full px-2 py-1 text-[13px] leading-5 font-medium text-ink-muted no-underline hover:text-ink">
                            <span class="flex text-orange-ink" aria-hidden="true">
                                @for ($s = 1; $s <= 5; $s++)<x-site.icon name="star" :size="14" :stroke="1.5" class="{{ $s <= floor($rating) ? 'fill-current' : '' }}" />@endfor
                            </span>
                            {{ number_format($rating, 1) }} · 40 Google reviews
                        </button>
                        <button type="button" data-scroll-to="specifications" class="inline-flex cursor-pointer items-center gap-1.5 rounded-full px-2 py-1 text-[13px] leading-5 font-medium text-navy underline decoration-1 underline-offset-4 hover:decoration-2">
                            <x-site.icon name="ruler" :size="14" />{{ isset($variations) && $variations->isNotEmpty() ? 'Sizes & prices' : 'Specifications' }}
                        </button>
                    </div>

                    <h1 class="text-display-lg text-ink">{{ $name }}</h1>

                    <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3 rounded-lg bg-paper-alt px-5 py-4 ring-1 ring-line" data-product-price>
                        <div>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                <p class="{{ $eyebrow }} text-ink-muted">Price · From</p>
                                {{-- Matches the JSON-LD offer (InStock) and the Merchant feed ("in stock"). --}}
                                <p class="inline-flex items-center gap-1.5 rounded-full bg-success-tint px-2.5 py-0.5 text-[13px] leading-5 font-semibold text-success">
                                    <span class="size-2 rounded-full bg-success" aria-hidden="true"></span>In stock
                                </p>
                            </div>
                            <p class="mt-1 flex items-baseline gap-2">
                                <span class="text-display-md tabular-nums text-ink">{{ \App\Support\ProductPricing::format($price['from']) }}</span>
                                <span class="text-body text-ink-muted">/ unit</span>
                            </p>
                        </div>
                        <p class="max-w-64 text-body-sm text-ink-muted">Final price depends on size, quantity and finish, and is confirmed in your free quote.</p>
                    </div>

                    @if (filled(strip_tags((string) $product->product_detail)))
                        <div class="text-body-lg text-ink-muted [&_a]:text-navy [&_a]:underline [&_p+p]:mt-3 [&_strong]:text-ink">
                            {!! clean_editor_html($product->product_detail) !!}
                        </div>
                    @endif

                    <ul class="flex flex-wrap gap-2">
                        @foreach ([['layers', 'From 100 boxes'], ['package', 'Free 3D proof'], ['truck', 'Ships flat'], ['palette', 'Free design']] as [$icon, $label])
                            <li class="inline-flex items-center gap-1.5 rounded-full bg-paper px-3 py-1.5 text-[13px] leading-5 font-medium text-ink ring-1 ring-line">
                                <x-site.icon :name="$icon" :size="15" class="text-teal-ink" />{{ $label }}
                            </li>
                        @endforeach
                    </ul>

                    <div id="quote" class="scroll-mt-28">
                        <livewire:product-order-form :product-id="$product->id" :product-name="$name" :key="'order-' . $product->id" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('site.sections.promises')

    {{-- ===================== SPECIFICATIONS ===================== --}}
    @include('site.sections.specs', ['variations' => $variations ?? collect()])

    {{-- ===================== DESCRIPTION ===================== --}}
    @include('site.sections.about', [
        'label' => 'Product details',
        'heading' => $product->product_name,
        'html' => $product->product_description,
    ])

    {{-- ===================== RELATED ===================== --}}
    @if ($relatedProducts->isNotEmpty())
        <section class="bg-paper-alt py-20 lg:py-24">
            <div class="mx-auto max-w-site px-4 sm:px-6">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="flex flex-col gap-3">
                        <p class="{{ $eyebrow }} text-orange-ink">You may also like</p>
                        <h2 class="text-display-lg text-ink">Related boxes</h2>
                    </div>
                    @if ($category)
                        <x-site.button variant="outline" :href="route('page', $category->slug)">All {{ $category->name }} <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                    @endif
                </div>
                <div class="mt-10 grid grid-cols-2 gap-3 sm:gap-6 md:grid-cols-3 xl:grid-cols-4">
                    @foreach ($relatedProducts->take(8) as $related)
                        <x-site.product-card :product="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('site.sections.finishes')
    @include('site.sections.steps')

    {{-- ===================== CLIENT CASE STUDIES ===================== --}}
    @if (count($stories))
        <section class="border-t border-line py-20 lg:py-24">
            <div class="mx-auto max-w-site px-4 sm:px-6">
                <div class="flex max-w-2xl flex-col gap-3">
                    <p class="{{ $eyebrow }} text-orange-ink">Case studies</p>
                    <h2 class="text-display-lg text-ink">Boxes we've made for brands like yours</h2>
                </div>
                <div class="mt-12 flex flex-col gap-12 lg:gap-16">
                    @foreach ($stories as $i => $story)
                        <article class="grid items-center gap-8 lg:gap-14 {{ ! empty($story['image']) ? 'lg:grid-cols-2' : '' }}">
                            @if (! empty($story['image']))
                                <div class="{{ $i % 2 ? 'lg:order-2' : '' }}">
                                    <img src="{{ $story['image'] }}" alt="Case study {{ $i + 1 }} for {{ $product->product_name }}" loading="lazy" decoding="async"
                                         class="aspect-[4/3] w-full rounded-lg object-cover shadow-card ring-1 ring-black/5">
                                </div>
                            @endif
                            <div class="min-w-0" data-expand>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-navy-tint px-3 py-1 text-[13px] leading-5 font-semibold text-navy">
                                    <x-site.icon name="star" :size="14" :stroke="1.75" />Case study {{ $i + 1 }}
                                </span>
                                @if (! empty($story['description']))
                                    <div id="story-body-{{ $i }}" data-expand-body
                                         class="cbz-prose mt-5 text-ink-muted [&_h2]:text-ink [&_h3]:text-ink [&_strong]:text-ink data-[collapsed=true]:max-h-[300px] data-[collapsed=true]:overflow-hidden">
                                        {!! clean_editor_html($story['description']) !!}
                                    </div>
                                    <div class="relative">
                                        <div aria-hidden="true" data-expand-fade hidden class="pointer-events-none absolute inset-x-0 bottom-full h-28 bg-linear-to-t from-paper to-transparent"></div>
                                        <button type="button" hidden data-expand-toggle aria-controls="story-body-{{ $i }}" aria-expanded="false"
                                                class="mt-5 inline-flex cursor-pointer items-center gap-2 rounded-full px-5 py-2.5 text-[15px] leading-5 font-semibold text-navy ring-1 ring-line-input transition hover:bg-navy hover:text-white hover:ring-navy">
                                            <span data-expand-label>Read more</span>
                                            <x-site.icon name="chevron-down" :size="18" class="transition-transform duration-200 [[aria-expanded=true]_&]:rotate-180" />
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('site.sections.reviews')

    @include('site.sections.faqs', [
        'faqs' => $faqs,
        'heading' => 'Questions about ' . \Illuminate\Support\Str::lower($product->product_name),
        'intro' => 'Sizing, printing, turnaround and proofs for this box.',
    ])

    @include('site.sections.brands')
    @include('site.sections.cta')

    @section('schema')
        {!! $schemaData['webpage'] !!}
        {!! $schemaData['breadcrumb'] !!}
        {!! $product->schema_org->toScript() !!}
        @if (count((array) $productFaqs))
            {!! $schemaData['faq'] !!}
        @else
            @include('site.partials.faq-schema', ['faqs' => $faqs])
        @endif
    @endsection
</div>
