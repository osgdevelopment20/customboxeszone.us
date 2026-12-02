{{--
    Specifications. Params: $variations (the product's active ProductVariation models, may be empty).
    With variations: one tab per standard size (its spec table and price tiers from the admin) plus a
    "Custom size" tab with the standard spec sheet. Without: the standard spec sheet only.
    Then the stock types, which the old page showed as "Stock Type & Thickness".
--}}
@php
    $eyebrow = 'font-mono text-eyebrow uppercase';
    $sizes = collect($variations ?? [])
        ->map(fn ($v) => ['id' => $v->id, 'title' => $v->title, 'sheet' => $v->spec_sheet])
        ->filter(fn ($v) => count($v['sheet']['specs']) || count($v['sheet']['prices']))
        ->values();

    $stocks = [
        ['cardboard.jpg', 'Cardboard', 'Eco-friendly board made to minimize environmental impact and reduce waste.'],
        ['kraft.jpg', 'Kraft', 'Sturdy, durable and dependable, used across many industries.'],
        ['rigid.jpg', 'Rigid', 'Highly protective and recyclable, for maximum durability and a premium feel.'],
        ['corrugated.jpg', 'Corrugated', 'Cost-effective and sustainable, ideal for branding and shipping.'],
    ];
@endphp
<section id="specifications" class="scroll-mt-24 bg-paper py-20 lg:py-24" aria-labelledby="specs-heading">
    <div class="mx-auto max-w-site px-4 sm:px-6">
        <div class="flex max-w-2xl flex-col gap-3">
            <p class="{{ $eyebrow }} text-orange-ink">Specifications</p>
            <h2 id="specs-heading" class="text-display-lg text-ink">{{ $sizes->isNotEmpty() ? 'Standard sizes & prices' : 'Box specifications' }}</h2>
            <p class="text-body-lg text-ink-muted">
                @if ($sizes->isNotEmpty())
                    Pick a standard size to see its specs and price, or choose “Custom size” for any dimensions you need.
                @else
                    Made to your exact size and style, with the stock, print and finish you choose.
                @endif
            </p>
        </div>

        @if ($sizes->isNotEmpty())
            <div class="mt-10" data-tabs>
                <div role="tablist" aria-label="Box sizes" class="scrollbar-none -mx-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:flex-wrap sm:px-0">
                    @foreach ($sizes as $i => $size)
                        <button type="button" role="tab" id="spec-tab-{{ $size['id'] }}" aria-controls="spec-panel-{{ $size['id'] }}"
                                aria-selected="{{ $i === 0 ? 'true' : 'false' }}" tabindex="{{ $i === 0 ? '0' : '-1' }}"
                                class="shrink-0 cursor-pointer rounded-full bg-paper px-4 py-2 text-[14px] leading-5 font-semibold text-ink-muted ring-1 ring-line transition hover:text-ink aria-selected:bg-navy aria-selected:text-white aria-selected:ring-navy">
                            {{ $size['title'] }}
                        </button>
                    @endforeach
                    <button type="button" role="tab" id="spec-tab-custom" aria-controls="spec-panel-custom" aria-selected="false" tabindex="-1"
                            class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-full bg-paper px-4 py-2 text-[14px] leading-5 font-semibold text-ink-muted ring-1 ring-line transition hover:text-ink aria-selected:bg-navy aria-selected:text-white aria-selected:ring-navy">
                        <x-site.icon name="ruler" :size="15" />Custom size
                    </button>
                </div>

                @foreach ($sizes as $i => $size)
                    @php
                        $specs = array_values(array_filter($size['sheet']['specs'], fn ($row) => strcasecmp($row[0], 'Box Size') !== 0));
                        $sizeRow = collect($size['sheet']['specs'])->first(fn ($row) => strcasecmp($row[0], 'Box Size') === 0);
                        $prices = $size['sheet']['prices'];
                        $dims = $size['sheet']['size'];
                        $best = count($prices) > 1 ? collect($prices)->sortBy(fn ($p) => (float) ltrim((string) ($p['each'] ?? $p['total']), '$'))->keys()->first() : null;
                    @endphp
                    <div role="tabpanel" id="spec-panel-{{ $size['id'] }}" aria-labelledby="spec-tab-{{ $size['id'] }}" tabindex="0" @if ($i > 0) hidden @endif
                         class="mt-6 grid gap-5 focus-visible:outline-offset-4 lg:grid-cols-12 lg:gap-6">
                        {{-- Spec card --}}
                        <div class="rounded-lg bg-paper p-6 shadow-card ring-1 ring-line sm:p-8 {{ count($prices) ? 'lg:col-span-7' : 'lg:col-span-12' }}">
                            @if ($sizeRow)
                                <div class="flex items-center gap-4 pb-5">
                                    <span class="grid size-12 shrink-0 place-items-center rounded-[12px] bg-teal-tint text-teal-ink"><x-site.icon name="ruler" :size="24" /></span>
                                    <div class="min-w-0">
                                        <p class="text-[13px] leading-5 text-ink-muted">{{ $dims && $dims['length'] ? 'Box size (L × W × H)' : 'Size' }}</p>
                                        <p class="font-mono text-[20px] leading-7 font-medium text-ink tabular-nums sm:text-[22px]">
                                            @if ($dims)
                                                {{ implode(' × ', array_filter([$dims['length'], $dims['width'], $dims['height']])) }}
                                                <span class="text-[15px] text-ink-muted">{{ $dims['units'] === 'inches' ? 'in' : $dims['units'] }}</span>
                                            @else
                                                {{ $sizeRow[1] }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            @endif
                            <dl>
                                @foreach ($specs as [$label, $value])
                                    <div class="flex items-baseline justify-between gap-4 border-t border-line py-3">
                                        <dt class="text-[14px] leading-5 text-ink-muted">{{ $label }}</dt>
                                        <dd class="text-right text-[15px] leading-5 font-semibold text-ink">
                                            @if (strcasecmp($value, 'Yes') === 0)
                                                <span class="inline-flex items-center gap-1 text-success"><x-site.icon name="check" :size="16" :stroke="2.5" />Included</span>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>

                        {{-- Price card --}}
                        @if (count($prices))
                            <div class="relative isolate flex flex-col overflow-hidden rounded-lg bg-navy-deep p-6 text-white sm:p-8 lg:col-span-5" data-surface="dark">
                                <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 -z-10 size-64 rounded-full bg-navy opacity-80 blur-3xl"></div>
                                <p class="{{ $eyebrow }} text-orange">Price per order</p>
                                <ul class="mt-3 divide-y divide-white/10">
                                    @foreach ($prices as $p => $tier)
                                        <li class="flex items-center justify-between gap-4 py-3.5">
                                            <span class="flex flex-wrap items-center gap-x-2.5 gap-y-1">
                                                <span class="font-display text-[18px] leading-6 font-semibold">{{ number_format($tier['qty']) }} boxes</span>
                                                @if ($p === $best)
                                                    <span class="rounded-full bg-orange px-2 py-0.5 text-[11px] leading-4 font-semibold tracking-wide text-on-orange uppercase">Best value</span>
                                                @endif
                                            </span>
                                            <span class="text-right">
                                                <span class="block font-mono text-[20px] leading-7 font-medium tabular-nums">{{ $tier['total'] }}</span>
                                                @if ($tier['each'])
                                                    <span class="block font-mono text-[13px] leading-4 text-ink-inverse-muted tabular-nums">{{ $tier['each'] }} / box</span>
                                                @endif
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                                <p class="mt-4 text-[13px] leading-5 text-ink-inverse-muted">For the specs shown. Want premium add-ons, a special finish or another material? Ask in your quote and we’ll price it for you.</p>
                                <div class="mt-auto pt-6">
                                    <x-site.button block data-prefill-size
                                                   data-length="{{ $dims['length'] ?? '' }}" data-width="{{ $dims['width'] ?? '' }}"
                                                   data-height="{{ $dims['height'] ?? '' }}" data-units="{{ $dims['units'] ?? '' }}">
                                        Quote this size <x-site.icon name="arrow-right" :size="18" />
                                    </x-site.button>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach

                <div role="tabpanel" id="spec-panel-custom" aria-labelledby="spec-tab-custom" tabindex="0" hidden class="mt-6 focus-visible:outline-offset-4">
                    @include('site.partials.spec-sheet')
                </div>
            </div>
        @else
            <div class="mt-10">
                @include('site.partials.spec-sheet')
            </div>
        @endif

        {{-- Stock types --}}
        <div class="mt-16 lg:mt-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex max-w-2xl flex-col gap-2">
                    <h3 class="text-display-sm text-ink">Stock type &amp; thickness</h3>
                    <p class="text-body text-ink-muted">From 10pt to 28pt (60lb to 400lb). Not sure which suits your product? We’ll recommend one with your quote.</p>
                </div>
            </div>
            <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                @foreach ($stocks as [$file, $title, $text])
                    <figure class="group overflow-hidden rounded-md bg-paper ring-1 ring-line transition hover:shadow-card">
                        <div class="aspect-5/4 overflow-hidden bg-paper-alt">
                            <img src="{{ asset('frontend/product-cards/' . $file) }}" alt="{{ $title }} board sample" width="1038" height="833" loading="lazy" decoding="async"
                                 class="size-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                        </div>
                        <figcaption class="p-4 sm:p-5">
                            <p class="font-display text-[17px] leading-6 font-semibold text-ink">{{ $title }}</p>
                            <p class="mt-1 text-[13px] leading-5 text-ink-muted sm:text-[14px]">{{ $text }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </div>
</section>
