{{-- Finishes & materials showcase (static sample photos). --}}
@php
    $eyebrow = 'font-mono text-eyebrow uppercase';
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
@endphp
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
