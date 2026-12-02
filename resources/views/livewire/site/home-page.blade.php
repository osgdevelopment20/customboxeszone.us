@php
    $stats = [
        ['500,000+', 'boxes printed every month'],
        ['100', 'boxes minimum order'],
        ['8–12', 'business days standard turnaround'],
        ['3', 'production hubs: USA, UK and Middle East'],
    ];
    $features = [
        ['palette', 'Free design support', 'Our in-house designers set up your artwork at no cost, from logo placement to full layouts.', 'bg-orange-tint text-orange-ink'],
        ['package', '3D proof before printing', 'See a flat view and a 3D mock-up first. Nothing is printed until you approve it.', 'bg-teal-tint text-teal-ink'],
        ['layers', 'Low minimum, 100 boxes', 'Start small, test your packaging, then scale up to wholesale runs.', 'bg-navy-tint text-navy'],
        ['clock', 'Quick turnaround', '8–12 business days after proof approval, or 4–6 with rush production.', 'bg-orange-tint text-orange-ink'],
        ['ruler', 'Any size, any style', 'Mailers, tuck ends, rigid, display and more, cut to your exact dimensions.', 'bg-teal-tint text-teal-ink'],
        ['tag', 'No extra charges', 'Die cutting, gluing, scoring and free shipping are included in your quote.', 'bg-navy-tint text-navy'],
    ];
    $rating = (float) ($overallRating ?: 4.3);
    $googleProfile = 'https://www.google.com/maps/place/Custom+Boxes+Zone+-+Custom+Packaging+Wholesale/@40.6317823,-73.968912,17z/data=!3m1!4b1!4m6!3m5!1s0x89c2458f5f0f88df:0xa323ea2a45d756d6!8m2!3d40.6317823!4d-73.9663371!16s%2Fg%2F11h6lrtrvh';
    $phone = trim((string) sys_settings('phone'));
    $tel = preg_replace('/[^0-9+]/', '', $phone);

    // Three real product photos for the hero fan (desktop).
    $heroProducts = collect(optional($productWithCategory->first())->products)
        ->map(fn ($p) => ['name' => $p->product_name, 'media' => $p->getMedia('product_back_image')->first() ?? $p->getMedia('product_front_image')->first()])
        ->filter(fn ($p) => $p['media'])
        ->take(3)
        ->values();
    $fan = [
        'left-0 top-6 -rotate-6',
        'left-[172px] top-0 rotate-2',
        'left-[344px] top-8 rotate-[7deg]',
    ];

    $eyebrow = 'font-mono text-eyebrow uppercase';
@endphp
<div>
    {{-- ===================== HERO ===================== --}}
    <section class="relative isolate overflow-hidden bg-navy-deep text-ink-inverse" data-surface="dark">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -left-48 -top-56 size-[720px] rounded-full bg-navy opacity-70 blur-3xl"></div>
            <div class="absolute -bottom-64 right-[-12%] size-[620px] rounded-full bg-teal opacity-30 blur-3xl"></div>
            <div class="absolute right-[30%] top-[-120px] size-[320px] rounded-full bg-orange opacity-[0.12] blur-3xl"></div>
            <div class="absolute inset-0 [mask-image:radial-gradient(ellipse_70%_80%_at_85%_20%,black_20%,transparent_75%)]">
                <div class="cbz-dieline-art absolute inset-0 bg-teal opacity-30"></div>
            </div>
        </div>

        <div class="mx-auto grid max-w-site gap-12 px-4 pb-28 pt-10 sm:px-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,500px)] lg:gap-14 lg:pb-36 lg:pt-12 xl:gap-20">
            <div class="flex min-w-0 flex-col gap-7 lg:pt-4">
                <div class="flex flex-wrap items-center gap-2 text-[13px] leading-5 font-medium">
                    <a href="{{ $googleProfile }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-white no-underline ring-1 ring-white/15 backdrop-blur hover:bg-white/15">
                        <span class="flex text-orange" aria-hidden="true">
                            @for ($s = 0; $s < 5; $s++)<x-site.icon name="star" :size="14" :stroke="1.5" class="fill-current" />@endfor
                        </span>
                        {{ number_format($rating, 1) }} on Google
                    </a>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-white ring-1 ring-white/15 backdrop-blur">
                        <x-site.icon name="package" :size="15" class="text-orange" />500,000+ boxes a month
                    </span>
                </div>

                <div class="[&_h1]:text-display-2xl [&_h1]:text-white">
                    {!! sys_settings('header_content') !!}
                </div>
                <span aria-hidden="true" class="-mt-2 block h-1.5 w-28 rounded-full bg-linear-to-r from-orange to-orange/0"></span>

                <p class="max-w-[54ch] text-body-lg text-ink-inverse-muted">Full-color CMYK and PMS printing on kraft, cardstock, corrugated and rigid board. Any size, any style, from just 100 boxes.</p>

                <ul class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:gap-x-6">
                    @foreach (['Free design support', '3D proof before printing', 'Free shipping'] as $point)
                        <li class="inline-flex items-center gap-2.5 text-[15px] leading-[22px] font-medium text-white">
                            <span class="grid size-6 place-items-center rounded-full bg-teal text-white"><x-site.icon name="check" :size="14" :stroke="3" /></span>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>

                <div class="flex flex-wrap items-center gap-3">
                    <x-site.button variant="light" :href="route('allproducts')">Browse box styles <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                    @if ($phone)
                        <x-site.button variant="outline-light" :href="'tel:' . $tel"><x-site.icon name="phone" :size="18" />{{ $phone }}</x-site.button>
                    @endif
                </div>

                {{-- Product fan: real photos, desktop only --}}
                @if ($heroProducts->count() === 3)
                    <div class="relative mt-4 h-[290px] max-lg:hidden" aria-hidden="true">
                        @foreach ($heroProducts as $i => $item)
                            <figure class="absolute w-[196px] rounded-md bg-white p-2 shadow-overlay transition-transform duration-300 ease-out hover:-translate-y-2 {{ $fan[$i] }}">
                                <img src="{{ $item['media']->getUrl('s') }}" alt="" width="180" height="180" decoding="async" class="aspect-square w-full rounded-[10px] object-cover">
                                <figcaption class="truncate px-1 pb-1 pt-2 text-[13px] leading-5 font-semibold text-ink">{{ $item['name'] }}</figcaption>
                            </figure>
                        @endforeach
                        <span class="absolute left-[508px] top-[-18px] grid size-[104px] rotate-12 place-items-center rounded-full bg-orange text-center font-display text-[14px] leading-4 font-bold text-on-orange shadow-glow ring-4 ring-navy-deep">
                            <span>From<span class="block text-[30px] leading-8">100</span>boxes</span>
                        </span>
                    </div>
                @endif
            </div>

            <div id="quote" class="relative min-w-0 scroll-mt-28 lg:self-start">
                <span class="absolute -top-3.5 right-6 z-10 rotate-2 rounded-full bg-orange px-3.5 py-1.5 text-[12px] leading-4 font-bold tracking-wide text-on-orange uppercase shadow-glow">Free · No obligation</span>
                <livewire:get-quote-for-product-page design="site" :with-artwork="false" />

                {{-- A real Google review under the form (desktop), so the column balances the photo fan --}}
                @php $heroReview = $googleReviews ? $googleReviews->first() : null; @endphp
                @if ($heroReview)
                    <figure class="mt-5 flex items-start gap-3 rounded-md bg-white/[0.07] p-4 ring-1 ring-white/10 backdrop-blur max-lg:hidden">
                        @if ($heroReview->reviewer_photo)
                            <img src="{{ $heroReview->reviewer_photo }}" alt="" width="40" height="40" loading="lazy" referrerpolicy="no-referrer" class="size-10 shrink-0 rounded-full object-cover ring-2 ring-white/20">
                        @else
                            <span class="grid size-10 shrink-0 place-items-center rounded-full bg-white/15 text-[13px] font-semibold text-white" aria-hidden="true">{{ Str::upper(Str::substr($heroReview->reviewer_name, 0, 2)) }}</span>
                        @endif
                        <div class="min-w-0">
                            <span class="flex text-orange" role="img" aria-label="Rated {{ (int) $heroReview->rating }} out of 5">
                                @for ($s = 1; $s <= 5; $s++)<x-site.icon name="star" :size="13" :stroke="1.5" class="{{ $s <= $heroReview->rating ? 'fill-current' : '' }}" />@endfor
                            </span>
                            <blockquote class="mt-1 line-clamp-2 text-[14px] leading-5 text-white">“{{ $heroReview->review_text }}”</blockquote>
                            <figcaption class="mt-1.5 text-[12px] leading-4 text-ink-inverse-muted">{{ $heroReview->reviewer_name }} · Google review</figcaption>
                        </div>
                    </figure>
                @endif
            </div>
        </div>
    </section>

    {{-- ===================== STATS (overlaps the hero) ===================== --}}
    <section class="relative z-10 -mt-16 px-4 sm:px-6 lg:-mt-20" aria-label="Custom Boxes Zone in numbers">
        <dl class="mx-auto grid max-w-site grid-cols-2 gap-y-8 rounded-lg bg-paper px-2 py-8 shadow-card ring-1 ring-line sm:px-4 lg:grid-cols-4 lg:py-10">
            @foreach ($stats as $i => [$value, $label])
                <div class="relative flex flex-col-reverse justify-end gap-2 px-4 lg:px-8">
                    @if ($i % 2 === 1 || $i === 2)
                        <span aria-hidden="true" class="cbz-dieline-y absolute inset-y-1 left-0 {{ $i === 2 ? 'max-lg:hidden' : '' }}"></span>
                    @endif
                    <dt class="text-body-sm text-ink-muted">{{ $label }}</dt>
                    <dd class="font-display text-[30px] leading-none font-bold tracking-tight text-navy tabular-nums sm:text-[44px] lg:text-[48px]">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- ===================== WHY US ===================== --}}
    <section class="py-20 lg:py-24">
        <div class="mx-auto max-w-site px-4 sm:px-6">
            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,460px)] lg:items-end">
                <div class="flex flex-col gap-3">
                    <p class="{{ $eyebrow }} text-orange-ink">Why Custom Boxes Zone</p>
                    <h2 class="text-display-lg text-ink">Everything included.<br class="max-sm:hidden"> Nothing hidden.</h2>
                </div>
                <p class="text-body-lg text-ink-muted">Free design help, a 3D proof and die cutting come with every order, so the price you're quoted is the price you pay.</p>
            </div>
            <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($features as [$icon, $title, $detail, $tone])
                    <li class="group flex gap-4 rounded-md bg-paper p-5 ring-1 ring-line transition duration-300 ease-out hover:-translate-y-1 hover:shadow-card hover:ring-transparent sm:block sm:p-7">
                        <span class="grid size-12 shrink-0 place-items-center rounded-[14px] transition-transform duration-300 group-hover:-rotate-6 sm:size-14 {{ $tone }}">
                            <x-site.icon :name="$icon" :size="26" />
                        </span>
                        <div class="min-w-0">
                            <h3 class="text-display-xs text-ink sm:mt-5">{{ $title }}</h3>
                            <p class="mt-1.5 text-body-sm text-ink-muted sm:mt-2 sm:text-body">{{ $detail }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ===================== BESTSELLERS ===================== --}}
    @if ($productWithCategory->isNotEmpty())
        <section class="bg-paper-alt py-20 lg:py-24">
            <div class="mx-auto max-w-site px-4 sm:px-6" data-tabs>
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="flex flex-col gap-3">
                        <p class="{{ $eyebrow }} text-orange-ink">Bestsellers</p>
                        <h2 class="text-display-lg text-ink">Boxes our customers order most</h2>
                    </div>
                    @if ($productWithCategory->count() > 1)
                        <div role="tablist" aria-label="Product categories" class="scrollbar-none flex gap-2 overflow-x-auto">
                            @foreach ($productWithCategory as $index => $category)
                                <button type="button" role="tab" id="home-tab-{{ $index }}" aria-controls="home-panel-{{ $index }}"
                                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}" tabindex="{{ $index === 0 ? '0' : '-1' }}"
                                        class="shrink-0 cursor-pointer rounded-full bg-paper px-4 py-2 text-[14px] leading-5 font-semibold text-ink-muted ring-1 ring-line transition hover:text-ink aria-selected:bg-navy aria-selected:text-white aria-selected:ring-navy">
                                    {{ $category->name }}
                                </button>
                            @endforeach
                        </div>
                    @else
                        <x-site.button variant="outline" :href="route('allproducts')">View all products <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                    @endif
                </div>

                @foreach ($productWithCategory as $index => $category)
                    <div @if ($productWithCategory->count() > 1) role="tabpanel" id="home-panel-{{ $index }}" aria-labelledby="home-tab-{{ $index }}" tabindex="0" @endif
                         class="pt-10 focus-visible:outline-offset-4" @if ($index > 0) hidden @endif>
                        @if ($category->products->isEmpty())
                            <p class="text-body text-ink-muted">No products in {{ $category->name }} yet.</p>
                        @else
                            <div class="grid grid-cols-2 gap-3 sm:gap-6 md:grid-cols-3 xl:grid-cols-4">
                                @foreach ($category->products->take(8) as $product)
                                    <x-site.product-card :product="$product" :category="$category->name" />
                                @endforeach
                            </div>
                            @if ($category->products->count() > 8)
                                <div class="mt-10 flex justify-center">
                                    <x-site.button variant="outline" :href="route('page', $category->slug)">See all {{ $category->products->count() }} {{ $category->name }} <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                                </div>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @include('site.sections.finishes')

    @include('site.sections.steps')

    {{-- ===================== SHOP BY CATEGORY ===================== --}}
    @if ($homepageSubcategories->isNotEmpty())
        <section class="bg-paper-alt py-20 lg:py-24">
            <div class="mx-auto max-w-site px-4 sm:px-6">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="flex flex-col gap-3">
                        <p class="{{ $eyebrow }} text-orange-ink">Shop by category</p>
                        <h2 class="text-display-lg text-ink">Packaging for every product</h2>
                    </div>
                    <x-site.button variant="outline" :href="route('allcategories')">All industries <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                </div>
                @php $catCount = $homepageSubcategories->count(); @endphp
                <div class="mt-12 grid gap-4 sm:gap-6 md:grid-cols-2 lg:grid-cols-6">
                    @foreach ($homepageSubcategories as $category)
                        @php $banner = $category->getMedia('homepage')->first(); @endphp
                        <a href="{{ route('page', $category->slug) }}" class="group relative block aspect-[588/250] max-w-full overflow-hidden rounded-md bg-paper no-underline shadow-raise ring-1 ring-black/5 transition duration-300 ease-out hover:-translate-y-1 hover:shadow-lift {{ $catCount === 5 && $loop->index < 2 ? 'lg:col-span-3' : 'lg:col-span-2' }} {{ $catCount % 2 === 1 && $loop->last ? 'md:max-lg:col-span-2' : '' }}">
                            @if ($banner)
                                <img src="{{ $banner->getUrl('homepage') }}" alt="{{ $category->name }}" width="588" height="250" loading="lazy" decoding="async"
                                     class="absolute inset-0 size-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                            @endif
                            <span class="absolute inset-y-0 left-0 flex w-1/2 flex-col justify-center gap-3 p-5">
                                <span class="font-display text-display-xs text-ink">{{ $category->name }}</span>
                                <span class="inline-flex items-center gap-1.5 self-start rounded-full bg-navy px-3.5 py-1.5 text-[13px] leading-5 font-semibold text-white transition-colors group-hover:bg-orange group-hover:text-on-orange">
                                    Shop now <x-site.icon name="arrow-right" :size="14" :stroke="2.25" />
                                </span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('site.sections.reviews')

    @include('site.sections.brands')

    @include('site.sections.about', [
        'heading' => 'Packaging built to fit, not forced to fit',
        'intro' => 'Custom printed boxes for startups and established brands, with local service in New York and delivery nationwide.',
        'html' => sys_settings('homepage_content'),
    ])

    @include('site.sections.faqs', ['faqs' => default_faqs()])
    @include('site.sections.cta')
</div>
