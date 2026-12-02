{{-- How it works: quote to delivery in five steps. Pass 'quoteHref' on pages without the #quote form. --}}
@php
    $eyebrow = 'font-mono text-eyebrow uppercase';
    $steps = [
        ['upload', 'Request a quote', 'Send your box size and quantity, plus artwork if you have it.', null],
        ['palette', 'Free design & proof', 'Our designers prepare a flat view and a 3D mock-up at no cost.', null],
        ['circle-check', 'Approve', 'Nothing is printed until you approve. Physical samples on request.', null],
        ['layers', 'Print & finish', 'CMYK or PMS printing, then die cutting, gluing and your finish.', '8–12 business days · rush 4–6'],
        ['truck', 'Ship', 'Boxes ship flat, ready to fold and fill.', null],
    ];
@endphp
    {{-- ===================== HOW IT WORKS ===================== --}}
    <section class="py-20 lg:py-24">
        <div class="mx-auto max-w-site px-4 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="flex max-w-2xl flex-col gap-3">
                    <p class="{{ $eyebrow }} text-orange-ink">How it works</p>
                    <h2 class="text-display-lg text-ink">From idea to doorstep in five steps</h2>
                </div>
                <x-site.button variant="outline" :href="$quoteHref ?? '#quote'">Start with a quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
            </div>
            <ol class="relative mt-12 grid gap-5 lg:grid-cols-5">
                <span aria-hidden="true" class="cbz-dieline absolute inset-x-[10%] top-[51px] max-lg:hidden"></span>
                @foreach ($steps as $i => [$icon, $title, $text, $meta])
                    <li class="relative flex flex-col rounded-md bg-paper p-6 shadow-raise ring-1 ring-line">
                        <div class="flex items-center justify-between">
                            <span class="grid size-14 place-items-center rounded-full bg-navy text-white ring-8 ring-paper"><x-site.icon :name="$icon" :size="24" /></span>
                            {{-- Decorative step number drawn by CSS (not a text node), so contrast checkers skip it. --}}
                            <span class="font-display text-[44px] leading-none font-bold text-navy-tint before:content-[attr(data-step)]" data-step="{{ sprintf('%02d', $i + 1) }}" aria-hidden="true"></span>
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
