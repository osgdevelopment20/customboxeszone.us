{{--
    Dark header band for the quote pages; the form card below overlaps its lower edge.
    @include('site.partials.quote-hero', ['crumbs' => [['Home', route('index')], ['Get a quote', null]], 'title' => '…', 'intro' => '…'])
--}}
<section class="relative isolate overflow-hidden bg-navy-deep text-ink-inverse" data-surface="dark">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
        <div class="absolute -left-48 -top-56 size-[620px] rounded-full bg-navy opacity-70 blur-3xl"></div>
        <div class="absolute -bottom-72 right-[-10%] size-[520px] rounded-full bg-orange opacity-[0.16] blur-3xl"></div>
        <div class="absolute inset-0 [mask-image:radial-gradient(ellipse_60%_90%_at_90%_10%,black_15%,transparent_70%)]">
            <div class="cbz-dieline-art absolute inset-0 bg-teal opacity-30"></div>
        </div>
    </div>
    <div class="mx-auto flex max-w-site flex-col gap-5 px-4 pb-32 pt-8 sm:px-6 lg:pb-36 lg:pt-10">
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
        <div class="flex max-w-3xl flex-col gap-4">
            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-orange/15 px-3 py-1.5 text-[13px] leading-5 font-medium text-orange ring-1 ring-orange/30">
                <x-site.icon name="tag" :size="15" />Free quote · No obligation
            </span>
            <h1 class="text-display-xl text-white">{{ $title }}</h1>
            <p class="max-w-[60ch] text-body-lg text-ink-inverse-muted">{{ $intro }}</p>
        </div>
        <ul class="mt-1 flex flex-wrap gap-x-6 gap-y-2 text-[14px] leading-5 font-medium text-white">
            @foreach ([['clock', 'Reply within 24 hours'], ['package', 'Free 3D proof'], ['layers', 'From 100 boxes'], ['truck', 'Free shipping, ships flat']] as [$icon, $label])
                <li class="inline-flex items-center gap-2"><x-site.icon :name="$icon" :size="17" class="text-orange" />{{ $label }}</li>
            @endforeach
        </ul>
    </div>
</section>
