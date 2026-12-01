{{--
    Category page hero: breadcrumb, H1, intro and the compact quote form.
    @include('site.sections.category-hero', [
        'crumbs' => [['Home', url], ['Retail Packaging', null]],   // last item is the current page
        'eyebrow' => 'Box by industry',
        'title' => $category->title ?: $category->name,
        'intro' => $category->description,                      // editor HTML, may be empty
        'count' => 12, 'countLabel' => 'styles',
        'quoteKey' => 'quote-' . $category->slug,
    ])
--}}
@php
    $intro = clean_editor_html($intro ?? '');
    $phone = trim((string) sys_settings('phone'));
    $tel = preg_replace('/[^0-9+]/', '', $phone);
@endphp
<section class="relative isolate overflow-hidden bg-navy-deep text-ink-inverse" data-surface="dark">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
        <div class="absolute -left-48 -top-56 size-[680px] rounded-full bg-navy opacity-70 blur-3xl"></div>
        <div class="absolute -bottom-64 right-[-12%] size-[560px] rounded-full bg-teal opacity-25 blur-3xl"></div>
        <div class="absolute inset-0 [mask-image:radial-gradient(ellipse_70%_80%_at_85%_20%,black_20%,transparent_75%)]">
            <div class="cbz-dieline-art absolute inset-0 bg-teal opacity-30"></div>
        </div>
    </div>

    <div class="mx-auto grid max-w-site gap-10 px-4 pb-16 pt-8 sm:px-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,480px)] lg:gap-14 lg:pb-20 lg:pt-10 xl:gap-20">
        <div class="flex min-w-0 flex-col gap-6">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] leading-5 text-ink-inverse-muted">
                    @foreach ($crumbs as $i => [$label, $url])
                        <li class="inline-flex items-center gap-2">
                            @if ($i > 0)<x-site.icon name="chevron-right" :size="14" class="text-white/40" />@endif
                            @if ($url && ! $loop->last)
                                <a href="{{ $url }}" class="text-ink-inverse-muted no-underline hover:text-white hover:underline">{{ $label }}</a>
                            @else
                                <span aria-current="page" class="font-medium text-white">{{ $label }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>

            <div class="flex flex-wrap items-center gap-2 text-[13px] leading-5 font-medium">
                @if (filled($eyebrow ?? null))
                    <span class="inline-flex items-center gap-2 rounded-full bg-orange/15 px-3 py-1.5 text-orange ring-1 ring-orange/30">{{ $eyebrow }}</span>
                @endif
                @if (! empty($count))
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-white ring-1 ring-white/15 backdrop-blur">
                        <x-site.icon name="package" :size="15" class="text-orange" />{{ number_format($count) }} {{ $countLabel ?? 'styles' }}
                    </span>
                @endif
            </div>

            <h1 class="text-display-xl text-white">{{ $title }}</h1>
            <span aria-hidden="true" class="-mt-2 block h-1.5 w-28 rounded-full bg-linear-to-r from-orange to-orange/0"></span>

            @if (filled(strip_tags($intro)))
                <div class="max-w-[62ch] text-body-lg text-ink-inverse-muted [&_a]:text-white [&_a]:underline [&_p+p]:mt-3 [&_strong]:font-semibold [&_strong]:text-white">
                    {!! $intro !!}
                </div>
            @endif

            <ul class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:gap-x-6">
                @foreach (['Free design support', '3D proof before printing', 'From 100 boxes'] as $point)
                    <li class="inline-flex items-center gap-2.5 text-[15px] leading-[22px] font-medium text-white">
                        <span class="grid size-6 place-items-center rounded-full bg-teal text-white"><x-site.icon name="check" :size="14" :stroke="3" /></span>
                        {{ $point }}
                    </li>
                @endforeach
            </ul>

            <div class="flex flex-wrap items-center gap-3">
                <x-site.button variant="light" href="#styles">Browse {{ ! empty($count) ? number_format($count) . ' ' : '' }}{{ $countLabel ?? 'styles' }} <x-site.icon name="chevron-down" :size="18" /></x-site.button>
                @if ($phone)
                    <x-site.button variant="outline-light" :href="'tel:' . $tel"><x-site.icon name="phone" :size="18" />{{ $phone }}</x-site.button>
                @endif
            </div>
        </div>

        <div id="quote" class="relative min-w-0 scroll-mt-28 lg:self-start">
            <span class="absolute -top-3.5 right-6 z-10 rotate-2 rounded-full bg-orange px-3.5 py-1.5 text-[12px] leading-4 font-bold tracking-wide text-on-orange uppercase shadow-glow">Free · No obligation</span>
            @livewire('get-quote-for-product-page', ['design' => 'site', 'withArtwork' => false], key($quoteKey ?? 'category-quote'))
        </div>
    </div>
</section>
