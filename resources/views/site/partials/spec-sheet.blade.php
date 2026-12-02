{{-- The standard spec sheet: what every custom box can be made with. Used by site.sections.specs. --}}
@php
    $sheet = [
        ['Box style', 'Any style: the one shown here or one you choose'],
        ['Dimensions', 'Any custom size or shape (L × W × H)'],
        ['Minimum order', '100 boxes · 1,000 Mylar bags (500 per design)'],
        ['Paper stock', '10pt to 28pt (60lb to 400lb) eco-friendly kraft, E-flute corrugated, bux board and cardstock'],
        ['Printing', 'No printing, CMYK, CMYK + 1 PMS color or CMYK + 2 PMS colors'],
        ['Finishing', 'Gloss or matte lamination, gloss AQ, gloss UV, matte UV, spot UV, embossing and foiling'],
        ['Included', 'Die cutting, gluing, scoring and perforation'],
        ['Eco options', 'Eco-friendly, recycled and biodegradable materials'],
        ['Proof', 'Flat view and 3D mock-up, physical sample on request'],
        ['Turnaround', '8–12 business days after proof approval, rush 4–6'],
        ['Shipping', 'Free, shipped flat'],
    ];
@endphp
<div class="grid gap-5 lg:grid-cols-12 lg:gap-6">
    <div class="rounded-lg bg-paper p-6 shadow-card ring-1 ring-line sm:p-8 lg:col-span-8">
        <dl>
            @foreach ($sheet as $i => [$label, $value])
                <div class="grid gap-1 py-3 sm:grid-cols-[180px_minmax(0,1fr)] sm:gap-6 {{ $i > 0 ? 'border-t border-line' : 'pt-0' }}">
                    <dt class="text-[14px] leading-6 font-semibold text-ink">{{ $label }}</dt>
                    <dd class="text-[15px] leading-6 text-ink-muted">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
    <div class="relative isolate flex flex-col overflow-hidden rounded-lg bg-orange-tint p-6 sm:p-8 lg:col-span-4">
        <div aria-hidden="true" class="cbz-dieline-art pointer-events-none absolute -bottom-6 -right-24 -z-10 h-[270px] w-[360px] bg-orange opacity-30 max-lg:hidden"></div>
        <span class="grid size-12 place-items-center rounded-[12px] bg-paper text-orange-ink shadow-raise"><x-site.icon name="ruler" :size="24" /></span>
        <h3 class="mt-5 text-display-sm text-ink">Any size. Any style.</h3>
        <p class="mt-2 text-body text-ink-muted">Send your dimensions and we’ll build the box around your product, with a free 3D proof before anything is printed.</p>
        <div class="mt-auto pt-6">
            <x-site.button href="#quote" block>Get a custom quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
        </div>
    </div>
</div>
