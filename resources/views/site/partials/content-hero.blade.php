{{--
    Light page header for content pages (about, contact, FAQ, policies).
    @include('site.partials.content-hero', [
        'crumbs' => [['Home', route('index')], ['About us', null]],   // last item is the current page
        'eyebrow' => 'About us',
        'title' => 'About Custom Boxes Zone',
        'intro' => 'Plain text intro',                               // optional
        'icon' => 'package',                                         // optional, x-site.icon name for the eyebrow
    ])
--}}
<section class="relative isolate overflow-hidden border-b border-line bg-paper-alt">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
        <div class="absolute -right-40 -top-48 size-[520px] rounded-full bg-navy-tint blur-3xl"></div>
        <div class="absolute -bottom-56 left-[-10%] size-[420px] rounded-full bg-orange-tint opacity-80 blur-3xl"></div>
        <div class="absolute inset-0 [mask-image:radial-gradient(ellipse_55%_90%_at_90%_10%,black_15%,transparent_70%)]">
            <div class="cbz-dieline-art absolute inset-0 bg-teal opacity-25"></div>
        </div>
    </div>
    <div class="mx-auto flex max-w-site flex-col gap-5 px-4 pb-12 pt-6 sm:px-6 lg:pb-16 lg:pt-8">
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

        <div class="flex max-w-3xl flex-col gap-4 pt-4 lg:pt-6">
            @if (filled($eyebrow ?? null))
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-paper px-3 py-1.5 font-mono text-eyebrow text-orange-ink uppercase shadow-raise ring-1 ring-line">
                    <x-site.icon :name="$icon ?? 'package'" :size="14" />{{ $eyebrow }}
                </span>
            @endif
            <h1 class="text-display-xl text-ink">{{ $title }}</h1>
            <span aria-hidden="true" class="-mt-1 block h-1.5 w-24 rounded-full bg-linear-to-r from-orange to-orange/0"></span>
            @if (filled($intro ?? null))
                <p class="max-w-[62ch] text-body-lg text-ink-muted">{{ $intro }}</p>
            @endif
        </div>
    </div>
</section>
