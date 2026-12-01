@php
    $features = [
        ['palette', 'Free design', '100% free support from our in-house designers'],
        ['truck', 'Free shipping', 'Boxes ship flat, ready to fold'],
        ['layers', 'Low min to start', 'From 100 boxes'],
        ['clock', 'Quick turnaround', '8–12 business days, rush 4–6'],
        ['ruler', 'Custom size & style', 'Any size and shape, made to your dimensions'],
        ['tag', 'No extra charges', 'Die cutting, gluing and scoring included'],
    ];
    $steps = [
        ['Request a quote', 'Send your box size, quantity and artwork, up to 10 files.', null],
        ['Free design & proof', 'Our in-house designers prepare a flat view and a 3D mock-up at no cost.', null],
        ['Approve', 'Nothing is printed until you approve. Physical samples on request.', null],
        ['Print & finish', 'CMYK or PMS printing, then die cutting, gluing and your finish.', '8–12 business days · rush 4–6'],
        ['Ship', 'Boxes ship flat, ready to fold and fill.', null],
    ];
    $rating = (float) ($overallRating ?: 4.3);
    $googleProfile = 'https://www.google.com/maps/place/Custom+Boxes+Zone+-+Custom+Packaging+Wholesale/@40.6317823,-73.968912,17z/data=!3m1!4b1!4m6!3m5!1s0x89c2458f5f0f88df:0xa323ea2a45d756d6!8m2!3d40.6317823!4d-73.9663371!16s%2Fg%2F11h6lrtrvh';
    $brands = [
        'v1749667216/12_gsyhhz.png', 'v1749667211/6_m1wlai.png', 'v1749667211/4_mu1rvz.png', 'v1749667212/15_hiba3d.png',
        'v1749667212/9_irittc.png', 'v1749667213/13_gag7mx.png', 'v1749667217/17_xgdday.png', 'v1749667213/10_de2nyi.png',
        'v1749667213/20_r3tuhl.png', 'v1749667213/19_z0w9ok.png', 'v1749667212/8_oxsy82.png', 'v1749667216/14_bfhyb0.png',
    ];
    $phone = trim((string) sys_settings('phone'));
    $eyebrow = 'font-mono text-eyebrow uppercase';
@endphp
<div>
    {{-- Hero: the headline (from settings) and the quote panel --}}
    <section class="border-b border-line bg-paper">
        <div class="mx-auto grid max-w-site gap-10 px-4 py-10 sm:px-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,500px)] lg:gap-14 lg:py-14 xl:gap-20">
            <div class="flex min-w-0 flex-col gap-6 lg:pt-6">
                <p class="{{ $eyebrow }} text-orange-ink">Custom printed packaging</p>
                <div class="[&_h1]:text-display-xl [&_h1]:text-ink [&_p]:mt-4 [&_p]:text-body-lg [&_p]:text-ink-muted">
                    {!! sys_settings('header_content') !!}
                </div>
                <p class="max-w-[52ch] text-body-lg text-ink-muted">Full-color CMYK and PMS printing on kraft, cardstock and corrugated board, in any size, from 100 boxes.</p>
                <ul class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:gap-x-6">
                    @foreach (['Free design support', '3D proof before printing', 'Ships flat'] as $point)
                        <li class="inline-flex items-center gap-2 text-[15px] leading-[22px] font-medium text-ink">
                            <span class="inline-grid size-6 place-items-center rounded-sm bg-teal-tint text-teal-ink"><x-site.icon name="check" :size="16" :stroke="2.25" /></span>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
                <div class="flex flex-wrap items-center gap-x-5 gap-y-3">
                    <x-site.button variant="outline" :href="route('allproducts')">Browse box styles</x-site.button>
                    @if ($phone)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="inline-flex items-center gap-2 text-body-sm text-ink-muted no-underline hover:text-ink">
                            <x-site.icon name="phone" :size="18" class="text-navy" />
                            or call <span class="font-mono font-semibold text-ink">{{ $phone }}</span>
                        </a>
                    @endif
                </div>
                <picture class="mt-4 block w-full max-w-[460px] max-lg:hidden">
                    <source media="(min-width: 992px)" srcset="https://res.cloudinary.com/dhxnzgb0d/image/upload/f_auto,q_auto,w_460/v1749757805/cbz-banner_ciqlmm.jpg 1x, https://res.cloudinary.com/dhxnzgb0d/image/upload/f_auto,q_auto,w_920/v1749757805/cbz-banner_ciqlmm.jpg 2x">
                    <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
                         alt="Custom Boxes Zone packaging: a printed kraft bag, rigid box, burger box and candle box" width="460" height="460"
                         class="aspect-square h-auto w-full object-contain" fetchpriority="high" decoding="async">
                </picture>
            </div>
            <div id="quote" class="min-w-0 scroll-mt-28 lg:sticky lg:top-28 lg:self-start">
                <livewire:get-quote-for-product-page design="site" />
            </div>
        </div>
    </section>

    {{-- The six promises, divided by die-line fold rules --}}
    <section class="border-b border-line bg-paper-alt" aria-label="Why Custom Boxes Zone">
        <ul class="mx-auto grid max-w-site grid-cols-2 px-2 py-4 sm:grid-cols-3 sm:px-4 xl:grid-cols-6">
            @foreach ($features as $i => [$icon, $title, $detail])
                <li class="relative flex flex-col gap-2 px-4 py-4 sm:px-5">
                    {{-- Fold-line divider before every item that doesn't start a row (2, 3 or 6 columns) --}}
                    <span aria-hidden="true" class="cbz-dieline-y absolute inset-y-4 left-0 hidden {{ $i % 2 ? 'max-sm:block' : '' }} {{ $i % 3 ? 'sm:max-xl:block' : '' }} {{ $i ? 'xl:block' : '' }}"></span>
                    <x-site.icon :name="$icon" :size="28" :stroke="1.5" class="text-navy" />
                    <span class="text-[15px] leading-5 font-semibold text-ink">{{ $title }}</span>
                    <span class="text-[13px] leading-[18px] text-ink-muted">{{ $detail }}</span>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- Popular packaging: tabs by category --}}
    @if ($productWithCategory->isNotEmpty())
        <section class="py-14 lg:py-16">
            <div class="mx-auto max-w-site px-4 sm:px-6">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div class="flex flex-col gap-2">
                        <p class="{{ $eyebrow }} text-ink-muted">Popular packaging</p>
                        <h2 class="text-display-lg text-ink">Boxes our customers order most</h2>
                    </div>
                    <x-site.button variant="text" :href="route('allproducts')">View all products <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                </div>

                <div class="mt-8" data-tabs>
                    @if ($productWithCategory->count() > 1)
                        <div role="tablist" aria-label="Product categories" class="scrollbar-none flex gap-6 overflow-x-auto shadow-[inset_0_-1px_0_var(--color-line)]">
                            @foreach ($productWithCategory as $index => $category)
                                <button type="button" role="tab" id="home-tab-{{ $index }}" aria-controls="home-panel-{{ $index }}"
                                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}" tabindex="{{ $index === 0 ? '0' : '-1' }}"
                                        class="relative shrink-0 cursor-pointer py-3 text-[15px] leading-[22px] font-semibold text-ink-muted hover:text-ink aria-selected:text-ink after:absolute after:inset-x-0 after:bottom-0 after:h-[3px] after:bg-navy after:opacity-0 aria-selected:after:opacity-100">
                                    {{ $category->name }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                    @foreach ($productWithCategory as $index => $category)
                        <div @if ($productWithCategory->count() > 1) role="tabpanel" id="home-panel-{{ $index }}" aria-labelledby="home-tab-{{ $index }}" tabindex="0" @endif
                             class="pt-8 focus-visible:outline-offset-4" @if ($index > 0) hidden @endif>
                            @if ($category->products->isEmpty())
                                <p class="text-body text-ink-muted">No products in {{ $category->name }} yet.</p>
                            @else
                                <div class="grid grid-cols-2 gap-3 sm:gap-6 md:grid-cols-3 xl:grid-cols-4">
                                    @foreach ($category->products as $product)
                                        <x-site.product-card :product="$product" :category="$category->name" />
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- How it works --}}
    <section class="border-y border-line bg-paper-alt py-14 lg:py-16">
        <div class="mx-auto max-w-site px-4 sm:px-6">
            <div class="flex max-w-2xl flex-col gap-2">
                <p class="{{ $eyebrow }} text-ink-muted">How it works</p>
                <h2 class="text-display-lg text-ink">From quote to your door in five steps</h2>
            </div>
            <ol class="mt-10 grid gap-6 lg:grid-cols-5">
                @foreach ($steps as $i => [$title, $text, $meta])
                    <li class="relative flex flex-col gap-2 max-lg:min-h-12 max-lg:pl-16 {{ $loop->last ? '' : 'after:absolute after:bg-[repeating-linear-gradient(90deg,var(--color-teal)_0_8px,transparent_8px_14px)] max-lg:after:bg-[repeating-linear-gradient(180deg,var(--color-teal)_0_8px,transparent_8px_14px)] after:left-14 after:-right-4 after:top-[23px] after:h-0.5 max-lg:after:left-[23px] max-lg:after:right-auto max-lg:after:top-14 max-lg:after:-bottom-4 max-lg:after:h-auto max-lg:after:w-0.5' }}">
                        <span class="z-[1] grid size-12 place-items-center rounded-sm bg-navy font-mono text-[16px] leading-none font-semibold text-ink-inverse tabular-nums max-lg:absolute max-lg:left-0 max-lg:top-0 lg:mb-2" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                        <h3 class="text-display-xs text-ink">{{ $title }}</h3>
                        <p class="text-body-sm text-ink-muted">{{ $text }}</p>
                        @if ($meta)
                            <p class="font-mono text-[12px] leading-[18px] font-medium text-teal-ink">{{ $meta }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Shop by category --}}
    @if ($homepageSubcategories->isNotEmpty())
        <section class="py-14 lg:py-16">
            <div class="mx-auto max-w-site px-4 sm:px-6">
                <div class="flex flex-col gap-2">
                    <p class="{{ $eyebrow }} text-ink-muted">Shop by category</p>
                    <h2 class="text-display-lg text-ink">Packaging for every product</h2>
                </div>
                <div class="mt-8 grid gap-4 sm:gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($homepageSubcategories as $category)
                        @php($banner = $category->getMedia('homepage')->first())
                        <a href="{{ route('page', $category->slug) }}" class="group relative block aspect-[588/250] max-w-full overflow-hidden rounded-md bg-paper-alt no-underline">
                            @if ($banner)
                                <img src="{{ $banner->getUrl('homepage') }}" alt="{{ $category->name }}" width="588" height="250" loading="lazy" decoding="async"
                                     class="absolute inset-0 size-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                            @endif
                            <span class="absolute inset-y-0 left-0 flex w-1/2 flex-col justify-center gap-2 p-5">
                                <span class="font-display text-display-xs text-ink">{{ $category->name }}</span>
                                <span class="inline-flex items-center gap-1 text-label text-navy group-hover:underline">Shop now <x-site.icon name="arrow-right" :size="16" class="transition-transform duration-150 group-hover:translate-x-0.5" /></span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Reviews --}}
    <section class="border-t border-line bg-paper-alt py-14 lg:py-16" data-carousel>
        <div class="mx-auto max-w-site px-4 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="flex flex-col gap-3">
                    <p class="{{ $eyebrow }} text-ink-muted">Reviews</p>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                        <span class="font-display text-[40px] leading-none font-bold text-ink tabular-nums">{{ number_format($rating, 1) }}</span>
                        <span class="inline-flex gap-0.5 text-orange-ink" role="img" aria-label="Rated {{ number_format($rating, 1) }} out of 5">
                            @for ($s = 1; $s <= 5; $s++)
                                <x-site.icon name="star" :size="20" :stroke="1.5" class="{{ $s <= floor($rating) ? 'fill-current' : '' }}" />
                            @endfor
                        </span>
                        <span class="text-body-sm text-ink-muted">Based on 40 Google reviews</span>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <x-site.button variant="text" :href="$googleProfile" target="_blank" rel="noopener">Review us on Google</x-site.button>
                    @if ($googleReviews && $googleReviews->count() > 1)
                        <button type="button" class="inline-grid size-11 cursor-pointer place-items-center rounded-sm border border-line-input bg-paper text-ink hover:border-navy disabled:cursor-default disabled:opacity-40" aria-label="Previous reviews" data-carousel-prev><x-site.icon name="chevron-left" /></button>
                        <button type="button" class="inline-grid size-11 cursor-pointer place-items-center rounded-sm border border-line-input bg-paper text-ink hover:border-navy disabled:cursor-default disabled:opacity-40" aria-label="Next reviews" data-carousel-next><x-site.icon name="chevron-right" /></button>
                    @endif
                </div>
            </div>

            @if ($googleReviews && $googleReviews->count())
                <ul class="scrollbar-none mt-8 flex snap-x snap-mandatory gap-4 overflow-x-auto sm:gap-6" data-carousel-track>
                    @foreach ($googleReviews as $review)
                        <li class="shrink-0 basis-[85%] snap-start sm:basis-[calc((100%_-_24px)/2)] lg:basis-[calc((100%_-_48px)/3)]">
                            <figure class="flex h-full flex-col gap-4 rounded-md border border-line bg-paper p-6">
                                <span class="inline-flex gap-0.5 text-orange-ink" role="img" aria-label="Rated {{ (int) $review->rating }} out of 5">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <x-site.icon name="star" :size="18" :stroke="1.5" class="{{ $s <= $review->rating ? 'fill-current' : '' }}" />
                                    @endfor
                                </span>
                                <blockquote class="line-clamp-6 text-body text-ink">{{ $review->review_text }}</blockquote>
                                <a href="{{ route('review.detail', $review->id) }}" class="text-body-sm font-medium text-navy underline underline-offset-[3px] hover:decoration-2">Read the full review</a>
                                <figcaption class="mt-auto flex items-center gap-3 border-t border-line pt-4">
                                    @if ($review->reviewer_photo)
                                        <img src="{{ $review->reviewer_photo }}" alt="" width="40" height="40" loading="lazy" referrerpolicy="no-referrer" class="size-10 rounded-full object-cover">
                                    @else
                                        <span class="grid size-10 place-items-center rounded-full bg-navy-tint text-[14px] leading-none font-semibold text-navy" aria-hidden="true">{{ Str::upper(Str::substr($review->reviewer_name, 0, 2)) }}</span>
                                    @endif
                                    <span>
                                        <span class="block text-[15px] leading-5 font-semibold text-ink">{{ $review->reviewer_name }}</span>
                                        <span class="block text-[13px] leading-[18px] text-ink-muted">Google review</span>
                                    </span>
                                </figcaption>
                            </figure>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    {{-- Brands --}}
    <section class="border-t border-line py-12" aria-labelledby="brands-heading">
        <div class="mx-auto max-w-site px-4 sm:px-6">
            <h2 id="brands-heading" class="{{ $eyebrow }} font-mono text-ink-muted">Brands we've packaged for</h2>
            <ul class="scrollbar-none mt-6 flex snap-x gap-4 overflow-x-auto lg:grid lg:grid-cols-6 lg:gap-6">
                @foreach ($brands as $i => $brand)
                    <li class="flex h-20 w-[160px] shrink-0 snap-start items-center justify-center rounded-md border border-line bg-paper px-4 lg:w-auto">
                        <img src="https://res.cloudinary.com/dhxnzgb0d/image/upload/w_216,f_auto,q_auto/{{ $brand }}" alt="Brand logo {{ $i + 1 }}" width="216" height="84" loading="lazy" decoding="async" class="max-h-14 w-auto object-contain">
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Closing call to action --}}
    <section class="bg-navy-tint">
        <div class="mx-auto flex max-w-site flex-col items-start gap-6 px-4 py-14 sm:px-6 md:flex-row md:items-center md:justify-between">
            <div class="flex max-w-2xl flex-col gap-2">
                <h2 class="text-display-md text-ink">Not sure which box you need?</h2>
                <p class="text-body-lg text-ink-muted">Tell us what you're packaging. We'll recommend a style, stock and finish, and send a free 3D proof.</p>
            </div>
            <x-site.button href="#quote" size="lg">Get a quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
        </div>
    </section>
</div>
