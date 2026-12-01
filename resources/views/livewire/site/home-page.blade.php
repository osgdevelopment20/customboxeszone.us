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
    $finishes = [
        ['foil-stamping.jpg', 'Foil stamping', 'Premium metallic foil on logos and type for a sophisticated touch.'],
        ['spot-uv.jpg', 'Spot UV', 'High-gloss shine on the areas you choose.'],
        ['embossing.jpg', 'Embossing', 'Raised detail that adds depth you can feel.'],
        ['holographic-foiling.jpg', 'Holographic foil', 'A rainbow effect that shifts from every angle.'],
        ['soft-touch-lamination.jpg', 'Soft-touch', 'A protective lamination that prevents toner chipping.'],
        ['kraft.jpg', 'Eco-friendly kraft', 'Natural, recyclable board with an earthy look.'],
        ['corrugated.jpg', 'E-flute corrugated', 'Strong, cost-effective board built for shipping.'],
        ['rigid.jpg', 'Rigid boxes', 'Thick chipboard for premium presentation.'],
        ['debossing.jpg', 'Debossing', 'Graphics pressed into the board for a refined feel.'],
    ];
    $steps = [
        ['upload', 'Request a quote', 'Send your box size and quantity, plus artwork if you have it.', null],
        ['palette', 'Free design & proof', 'Our designers prepare a flat view and a 3D mock-up at no cost.', null],
        ['circle-check', 'Approve', 'Nothing is printed until you approve. Physical samples on request.', null],
        ['layers', 'Print & finish', 'CMYK or PMS printing, then die cutting, gluing and your finish.', '8–12 business days · rush 4–6'],
        ['truck', 'Ship', 'Boxes ship flat, ready to fold and fill.', null],
    ];
    $rating = (float) ($overallRating ?: 4.3);
    $googleProfile = 'https://www.google.com/maps/place/Custom+Boxes+Zone+-+Custom+Packaging+Wholesale/@40.6317823,-73.968912,17z/data=!3m1!4b1!4m6!3m5!1s0x89c2458f5f0f88df:0xa323ea2a45d756d6!8m2!3d40.6317823!4d-73.9663371!16s%2Fg%2F11h6lrtrvh';
    $brands = [
        'v1749667216/12_gsyhhz.png', 'v1749667211/6_m1wlai.png', 'v1749667211/4_mu1rvz.png', 'v1749667212/15_hiba3d.png',
        'v1749667212/9_irittc.png', 'v1749667213/13_gag7mx.png', 'v1749667217/17_xgdday.png', 'v1749667213/10_de2nyi.png',
        'v1749667213/20_r3tuhl.png', 'v1749667213/19_z0w9ok.png', 'v1749667212/8_oxsy82.png', 'v1749667216/14_bfhyb0.png',
    ];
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

    {{-- ===================== FINISHES ===================== --}}
    <section class="relative isolate overflow-hidden bg-navy-deep py-20 text-white lg:py-24" data-surface="dark">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -right-40 -top-40 size-[560px] rounded-full bg-navy opacity-70 blur-3xl"></div>
            <div class="absolute -bottom-56 -left-40 size-[520px] rounded-full bg-orange opacity-[0.14] blur-3xl"></div>
        </div>
        <div class="mx-auto max-w-site px-4 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="flex max-w-2xl flex-col gap-3">
                    <p class="{{ $eyebrow }} text-orange">Finishes &amp; materials</p>
                    <h2 class="text-display-lg text-white">Finishes that get your box noticed</h2>
                    <p class="text-body-lg text-ink-inverse-muted">Foil, spot UV, embossing and more, on kraft, corrugated or rigid board. Ask for any of them in your quote.</p>
                </div>
                <x-site.button variant="light" href="#quote">Add a finish to my quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
            </div>
            <div class="mt-12 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4 lg:gap-5">
                @foreach ($finishes as $i => [$file, $title, $text])
                    <figure class="group relative overflow-hidden rounded-md bg-navy ring-1 ring-white/10 {{ $i === 0 ? 'col-span-2 aspect-[4/3] lg:row-span-2 lg:aspect-auto' : 'aspect-[4/3]' }}">
                        <img src="{{ asset('frontend/product-cards/' . $file) }}" alt="{{ $title }} sample" width="1038" height="833" loading="lazy" decoding="async"
                             class="absolute inset-0 size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                        <div aria-hidden="true" class="absolute inset-0 bg-linear-to-t from-navy-deep from-5% via-navy-deep/70 via-35% to-transparent to-75%"></div>
                        <figcaption class="absolute inset-x-0 bottom-0 p-4 lg:p-5 {{ $i === 0 ? 'lg:p-8' : '' }}">
                            <p class="font-display font-semibold text-white {{ $i === 0 ? 'text-[22px] leading-7 lg:text-display-md' : 'text-[17px] leading-6' }}">{{ $title }}</p>
                            <p class="mt-1 text-[13px] leading-[18px] text-white/75 {{ $i === 0 ? 'lg:max-w-sm lg:text-body' : 'max-sm:hidden' }}">{{ $text }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== HOW IT WORKS ===================== --}}
    <section class="py-20 lg:py-24">
        <div class="mx-auto max-w-site px-4 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="flex max-w-2xl flex-col gap-3">
                    <p class="{{ $eyebrow }} text-orange-ink">How it works</p>
                    <h2 class="text-display-lg text-ink">From idea to doorstep in five steps</h2>
                </div>
                <x-site.button variant="outline" href="#quote">Start with a quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
            </div>
            <ol class="relative mt-12 grid gap-5 lg:grid-cols-5">
                <span aria-hidden="true" class="cbz-dieline absolute inset-x-[10%] top-[51px] max-lg:hidden"></span>
                @foreach ($steps as $i => [$icon, $title, $text, $meta])
                    <li class="relative flex flex-col rounded-md bg-paper p-6 shadow-raise ring-1 ring-line">
                        <div class="flex items-center justify-between">
                            <span class="grid size-14 place-items-center rounded-full bg-navy text-white ring-8 ring-paper"><x-site.icon :name="$icon" :size="24" /></span>
                            <span class="font-display text-[44px] leading-none font-bold text-navy-tint" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                        </div>
                        <h3 class="mt-5 text-display-xs text-ink">{{ $title }}</h3>
                        <p class="mt-2 text-body-sm text-ink-muted">{{ $text }}</p>
                        @if ($meta)
                            <p class="mt-3 inline-flex self-start rounded-full bg-teal-tint px-2.5 py-1 font-mono text-[11.5px] leading-4 font-medium text-teal-ink">{{ $meta }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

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

    {{-- ===================== REVIEWS ===================== --}}
    <section class="py-20 lg:py-24" data-carousel>
        <div class="mx-auto grid max-w-site gap-6 px-4 sm:px-6 lg:grid-cols-[360px_minmax(0,1fr)] lg:gap-8">
            <div class="relative isolate flex flex-col overflow-hidden rounded-lg bg-navy-deep p-8 text-white" data-surface="dark">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
                    <div class="absolute -right-24 -top-24 size-72 rounded-full bg-navy opacity-80 blur-3xl"></div>
                </div>
                <p class="{{ $eyebrow }} text-orange">Reviews</p>
                <h2 class="mt-3 text-display-md text-white">What our customers say</h2>
                <div class="mt-8 flex items-end gap-2">
                    <span class="font-display text-[72px] leading-[0.85] font-bold tabular-nums">{{ number_format($rating, 1) }}</span>
                    <span class="pb-1 text-body text-ink-inverse-muted">/ 5</span>
                </div>
                <span class="mt-3 inline-flex gap-1 text-orange" role="img" aria-label="Rated {{ number_format($rating, 1) }} out of 5">
                    @for ($s = 1; $s <= 5; $s++)
                        <x-site.icon name="star" :size="22" :stroke="1.5" class="{{ $s <= floor($rating) ? 'fill-current' : '' }}" />
                    @endfor
                </span>
                <p class="mt-2 text-body-sm text-ink-inverse-muted">Based on 40 Google reviews</p>
                <div class="mt-auto flex flex-wrap items-center gap-3 pt-8">
                    <x-site.button variant="light" size="sm" :href="$googleProfile" target="_blank" rel="noopener">Review us on Google</x-site.button>
                    @if ($googleReviews && $googleReviews->count() > 2)
                        <div class="ml-auto flex gap-2">
                            <button type="button" class="inline-grid size-10 cursor-pointer place-items-center rounded-full bg-white/10 text-white ring-1 ring-white/20 hover:bg-white/20 disabled:cursor-default disabled:opacity-35" aria-label="Previous reviews" data-carousel-prev><x-site.icon name="chevron-left" /></button>
                            <button type="button" class="inline-grid size-10 cursor-pointer place-items-center rounded-full bg-white/10 text-white ring-1 ring-white/20 hover:bg-white/20 disabled:cursor-default disabled:opacity-35" aria-label="Next reviews" data-carousel-next><x-site.icon name="chevron-right" /></button>
                        </div>
                    @endif
                </div>
            </div>

            @if ($googleReviews && $googleReviews->count())
                <ul class="scrollbar-none flex min-w-0 snap-x snap-mandatory gap-5 overflow-x-auto pb-2" data-carousel-track>
                    @foreach ($googleReviews as $review)
                        <li class="shrink-0 basis-[85%] snap-start sm:basis-[calc((100%_-_20px)/2)]">
                            <figure class="flex h-full flex-col rounded-md bg-paper p-7 shadow-raise ring-1 ring-line">
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex gap-0.5 text-orange-ink" role="img" aria-label="Rated {{ (int) $review->rating }} out of 5">
                                        @for ($s = 1; $s <= 5; $s++)
                                            <x-site.icon name="star" :size="18" :stroke="1.5" class="{{ $s <= $review->rating ? 'fill-current' : '' }}" />
                                        @endfor
                                    </span>
                                    <svg aria-hidden="true" width="36" height="28" viewBox="0 0 36 28" class="text-orange-tint"><path fill="currentColor" d="M0 28V16.8C0 7.4 5 1.8 14.4 0l1.6 4.4C10.6 6 8.2 9 7.8 13.4H15V28H0Zm21 0V16.8C21 7.4 26 1.8 35.4 0L37 4.4C31.6 6 29.2 9 28.8 13.4H36V28H21Z"/></svg>
                                </div>
                                <blockquote class="mt-5 line-clamp-6 text-body text-ink">{{ $review->review_text }}</blockquote>
                                <a href="{{ route('review.detail', $review->id) }}" class="mt-3 text-body-sm font-medium text-navy underline underline-offset-[3px] hover:decoration-2">Read the full review</a>
                                <figcaption class="mt-auto flex items-center gap-3 border-t border-line pt-5">
                                    @if ($review->reviewer_photo)
                                        <img src="{{ $review->reviewer_photo }}" alt="" width="44" height="44" loading="lazy" referrerpolicy="no-referrer" class="size-11 rounded-full object-cover ring-2 ring-white shadow-raise">
                                    @else
                                        <span class="grid size-11 place-items-center rounded-full bg-navy-tint text-[14px] leading-none font-semibold text-navy" aria-hidden="true">{{ Str::upper(Str::substr($review->reviewer_name, 0, 2)) }}</span>
                                    @endif
                                    <span class="min-w-0">
                                        <span class="block truncate text-[15px] leading-5 font-semibold text-ink">{{ $review->reviewer_name }}</span>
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

    {{-- ===================== BRANDS MARQUEE ===================== --}}
    <section class="border-y border-line bg-paper py-12" aria-labelledby="brands-heading">
        <h2 id="brands-heading" class="px-4 text-center font-mono text-eyebrow text-ink-muted uppercase">Trusted by brands like</h2>
        <div class="relative mt-8 overflow-hidden [mask-image:linear-gradient(90deg,transparent,black_12%,black_88%,transparent)] motion-reduce:overflow-x-auto">
            <ul class="flex w-max animate-marquee items-center gap-14 hover:[animation-play-state:paused] motion-reduce:animate-none">
                @foreach (array_merge($brands, $brands) as $i => $brand)
                    @php $copy = $i >= count($brands); @endphp
                    <li class="flex h-16 w-[150px] shrink-0 items-center justify-center" @if ($copy) aria-hidden="true" @endif>
                        <img src="https://res.cloudinary.com/dhxnzgb0d/image/upload/w_216,f_auto,q_auto/{{ $brand }}" alt="{{ $copy ? '' : 'Brand logo ' . ($i + 1) }}" width="216" height="84" loading="lazy" decoding="async"
                             class="max-h-14 w-auto object-contain opacity-60 grayscale transition duration-300 hover:opacity-100 hover:grayscale-0">
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ===================== ABOUT (homepage description from settings) ===================== --}}
    @php
        // The stored HTML carries literal "\n" sequences and **bold** markers from the editor; tidy them for display.
        $about = (string) sys_settings('homepage_content');
        $about = str_replace(['\r\n', '\n'], '', $about);
        $about = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $about);
        $faqs = default_faqs();
        $email = trim((string) sys_settings('email'));
    @endphp
    @if (filled(strip_tags($about)))
        <section class="py-20 lg:py-24" aria-labelledby="about-heading">
            <div class="mx-auto grid max-w-site gap-10 px-4 sm:px-6 lg:grid-cols-[minmax(0,380px)_minmax(0,1fr)] lg:gap-16">
                <div class="lg:sticky lg:top-28 lg:self-start">
                    <p class="{{ $eyebrow }} text-orange-ink">About Custom Boxes Zone</p>
                    <h2 id="about-heading" class="mt-3 text-display-lg text-ink">Packaging built to fit, not forced to fit</h2>
                    <p class="mt-4 text-body-lg text-ink-muted">Custom printed boxes for startups and established brands, with local service in New York and delivery nationwide.</p>
                    <dl class="mt-8 grid grid-cols-2 gap-3">
                        @foreach ([['100', 'boxes minimum'], ['500k+', 'boxes a month'], ['8–12', 'day turnaround'], ['Free', 'design & 3D proof']] as [$value, $label])
                            <div class="rounded-md bg-paper-alt p-4">
                                <dt class="sr-only">{{ $label }}</dt>
                                <dd class="font-display text-[26px] leading-none font-bold text-navy">{{ $value }}</dd>
                                <dd class="mt-1.5 text-[13px] leading-[18px] text-ink-muted">{{ $label }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <x-site.button href="#quote" class="mt-8">Get a free quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                </div>

                <div class="min-w-0" data-expand>
                    <div id="about-body" data-expand-body
                         class="cbz-prose text-ink-muted [&_h2]:text-ink [&_h3]:text-ink [&_strong]:text-ink [&>p:first-child]:text-body-lg [&>p:first-child]:text-ink data-[collapsed=true]:max-h-[560px] data-[collapsed=true]:overflow-hidden">
                        {!! $about !!}
                    </div>
                    <div class="relative">
                        <div aria-hidden="true" data-expand-fade hidden class="pointer-events-none absolute inset-x-0 bottom-full h-40 bg-linear-to-t from-paper to-transparent"></div>
                        <button type="button" hidden data-expand-toggle aria-controls="about-body" aria-expanded="false"
                                class="mt-6 inline-flex cursor-pointer items-center gap-2 rounded-full px-5 py-2.5 text-[15px] leading-5 font-semibold text-navy ring-1 ring-line-input transition hover:bg-navy hover:text-white hover:ring-navy">
                            <span data-expand-label>Read more</span>
                            <x-site.icon name="chevron-down" :size="18" class="transition-transform duration-200 [[aria-expanded=true]_&]:rotate-180" />
                        </button>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== FAQS ===================== --}}
    @if (count($faqs))
        <section class="bg-paper-alt py-20 lg:py-24" aria-labelledby="faq-heading">
            <div class="mx-auto grid max-w-site gap-10 px-4 sm:px-6 lg:grid-cols-[minmax(0,380px)_minmax(0,1fr)] lg:gap-16">
                <div class="lg:sticky lg:top-28 lg:self-start">
                    <p class="{{ $eyebrow }} text-orange-ink">FAQs</p>
                    <h2 id="faq-heading" class="mt-3 text-display-lg text-ink">Questions, answered</h2>
                    <p class="mt-4 text-body-lg text-ink-muted">The questions customers ask most about turnaround, printing, samples and proofs.</p>

                    <div class="relative isolate mt-8 overflow-hidden rounded-lg bg-navy-deep p-6 text-white" data-surface="dark">
                        <div aria-hidden="true" class="pointer-events-none absolute -right-16 -top-16 -z-10 size-48 rounded-full bg-navy opacity-80 blur-2xl"></div>
                        <p class="font-display text-[20px] leading-6 font-semibold text-white">Still have a question?</p>
                        <p class="mt-1.5 text-body-sm text-ink-inverse-muted">Talk to a packaging specialist. We're happy to help you pick a style, stock and finish.</p>
                        <div class="mt-5 flex flex-col gap-2.5">
                            @if ($phone)
                                <a href="tel:{{ $tel }}" class="inline-flex items-center gap-3 text-[15px] leading-5 font-semibold text-white no-underline hover:underline">
                                    <span class="grid size-9 place-items-center rounded-full bg-white/10"><x-site.icon name="phone" :size="16" /></span>{{ $phone }}
                                </a>
                            @endif
                            @if ($email)
                                <a href="mailto:{{ $email }}" class="inline-flex items-center gap-3 text-[15px] leading-5 font-semibold break-all text-white no-underline hover:underline">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-full bg-white/10"><x-site.icon name="mail" :size="16" /></span>{{ $email }}
                                </a>
                            @endif
                        </div>
                        <x-site.button variant="light" size="sm" :href="route('faq')" class="mt-6">See all FAQs <x-site.icon name="arrow-right" :size="16" /></x-site.button>
                    </div>
                </div>

                <div class="flex min-w-0 flex-col gap-3">
                    @foreach ($faqs as $i => $faq)
                        <details class="group rounded-md bg-paper shadow-raise ring-1 ring-line transition open:ring-navy/30" @if ($i === 0) open @endif>
                            <summary class="flex cursor-pointer list-none items-start gap-4 p-5 sm:p-6 [&::-webkit-details-marker]:hidden">
                                <span class="mt-0.5 font-mono text-[13px] leading-6 font-semibold text-orange-ink tabular-nums">{{ sprintf('%02d', $i + 1) }}</span>
                                <span class="min-w-0 flex-1 text-[17px] leading-6 font-semibold text-ink group-hover:text-navy">{{ $faq['question'] }}</span>
                                <span class="grid size-8 shrink-0 place-items-center rounded-full bg-navy-tint text-navy transition duration-200 group-open:rotate-45 group-open:bg-navy group-open:text-white" aria-hidden="true">
                                    <x-site.icon name="plus" :size="16" :stroke="2.25" />
                                </span>
                            </summary>
                            <div class="-mt-1 px-5 pb-6 pl-[52px] text-body text-ink-muted sm:px-6 sm:pl-[60px]">{!! nl2br(e($faq['answer'])) !!}</div>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===================== CALL TO ACTION ===================== --}}
    <section class="relative isolate overflow-hidden bg-orange">
        <div aria-hidden="true" class="cbz-dieline-art absolute inset-0 -z-10 bg-navy-deep opacity-[0.14]"></div>
        <div class="mx-auto flex max-w-site flex-col gap-8 px-4 py-16 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:py-20">
            <div class="max-w-2xl">
                <h2 class="text-display-lg text-navy-deep">Ready to see your box?</h2>
                <p class="mt-3 text-body-lg text-navy-deep">Send your size and quantity. We'll reply with pricing and a free 3D proof, no obligation.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <x-site.button variant="secondary" size="lg" href="#quote" class="bg-navy-deep hover:bg-navy">Get my free quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                @if ($phone)
                    <x-site.button variant="outline" size="lg" :href="'tel:' . $tel" class="border-navy-deep bg-transparent text-navy-deep hover:bg-white/25"><x-site.icon name="phone" :size="18" />{{ $phone }}</x-site.button>
                @endif
            </div>
        </div>
    </section>
</div>
