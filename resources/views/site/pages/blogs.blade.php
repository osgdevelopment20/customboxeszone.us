{{-- Blog index: the latest article in the hero, then every article in a grid (site.js [data-reveal] shows 12 at a time). --}}
@extends('site.layouts.app')

@section('schema')
    {!! $blogSchema ?? '' !!}
@endsection

@section('content')
@php
    $eyebrow = 'font-mono text-eyebrow uppercase';
    $featured = $blogs->first();
    $rest = $blogs->slice(1)->values();
    $step = 12;
    $featuredDate = $featured && $featured->posted_date ? \Illuminate\Support\Carbon::parse($featured->posted_date) : null;
    $featuredExcerpt = $featured ? trim(strip_tags(html_entity_decode((string) ($featured->blog_sdis ?: $featured->meta_description)))) : '';
@endphp

    {{-- ===================== HERO + LATEST ARTICLE ===================== --}}
    <section class="relative isolate overflow-hidden bg-navy-deep text-ink-inverse" data-surface="dark">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -left-48 -top-56 size-[680px] rounded-full bg-navy opacity-70 blur-3xl"></div>
            <div class="absolute -bottom-64 right-[-12%] size-[560px] rounded-full bg-teal opacity-25 blur-3xl"></div>
            <div class="absolute inset-0 [mask-image:radial-gradient(ellipse_70%_80%_at_15%_90%,black_20%,transparent_75%)]">
                <div class="cbz-dieline-art absolute inset-0 bg-teal opacity-30"></div>
            </div>
        </div>

        <div class="mx-auto grid max-w-site gap-10 px-4 pb-16 pt-8 sm:px-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,560px)] lg:items-center lg:gap-14 lg:pb-20 lg:pt-10">
            <div class="flex min-w-0 flex-col gap-6">
                <nav aria-label="Breadcrumb">
                    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] leading-5 text-ink-inverse-muted">
                        <li class="inline-flex items-center gap-2"><a href="{{ route('index') }}" class="text-ink-inverse-muted no-underline hover:text-white hover:underline">Home</a></li>
                        <li class="inline-flex items-center gap-2"><x-site.icon name="chevron-right" :size="14" class="text-white/40" /><span aria-current="page" class="font-medium text-white">Blog</span></li>
                    </ol>
                </nav>
                <div class="flex flex-wrap items-center gap-2 text-[13px] leading-5 font-medium">
                    <span class="inline-flex items-center gap-2 rounded-full bg-orange/15 px-3 py-1.5 text-orange ring-1 ring-orange/30">Packaging ideas &amp; guides</span>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-white ring-1 ring-white/15 backdrop-blur">
                        <x-site.icon name="layers" :size="15" class="text-orange" />{{ number_format($blogs->count()) }} articles
                    </span>
                </div>
                <h1 class="text-display-xl text-white">Our blog</h1>
                <span aria-hidden="true" class="-mt-2 block h-1.5 w-28 rounded-full bg-linear-to-r from-orange to-orange/0"></span>
                <p class="max-w-[54ch] text-body-lg text-ink-inverse-muted">Guides and ideas on custom boxes, materials, printing and finishes, from the team that designs and prints them every day.</p>
            </div>

            @if ($featured)
                <article class="group relative flex min-w-0 flex-col overflow-hidden rounded-lg bg-paper text-ink shadow-overlay ring-1 ring-white/10">
                    <div class="relative aspect-2/1 overflow-hidden bg-paper-alt">
                        @if ($featured->blog_image_url)
                            <img src="{{ $featured->blog_image_url }}" alt="{{ $featured->blog_img_title ?: $featured->title }}" width="800" height="400" loading="eager" fetchpriority="high" decoding="async"
                                 class="absolute inset-0 size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                        @endif
                        <span class="absolute left-4 top-4 rounded-full bg-orange px-3 py-1 font-mono text-[11px] leading-4 font-semibold tracking-[0.08em] text-on-orange uppercase shadow-raise">Latest article</span>
                    </div>
                    <div class="flex flex-col gap-3 p-6 sm:p-7">
                        @if ($featuredDate)
                            <time datetime="{{ $featuredDate->toDateString() }}" class="font-mono text-[12px] leading-4 font-medium tracking-[0.06em] text-ink-muted uppercase">{{ $featuredDate->format('M j, Y') }}</time>
                        @endif
                        <h2 class="text-display-sm text-ink">
                            <a href="{{ route('blog.detail', $featured->slug) }}" title="{{ $featured->title }}"
                               class="text-inherit no-underline after:absolute after:inset-0 after:rounded-lg focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:outline-offset-2 focus-visible:after:outline-white">{{ $featured->title }}</a>
                        </h2>
                        @if ($featuredExcerpt !== '')
                            <p class="line-clamp-2 text-body-sm text-ink-muted">{{ $featuredExcerpt }}</p>
                        @endif
                        <span class="inline-flex items-center gap-1.5 pt-1 text-[15px] leading-5 font-semibold text-navy" aria-hidden="true">
                            Read article <x-site.icon name="arrow-right" :size="18" :stroke="2" class="transition-transform duration-200 group-hover:translate-x-0.5" />
                        </span>
                    </div>
                </article>
            @endif
        </div>
    </section>

    {{-- ===================== ALL ARTICLES ===================== --}}
    @if ($rest->isNotEmpty())
        <section class="bg-paper-alt py-16 lg:py-20" aria-labelledby="blog-all-heading" data-reveal data-reveal-step="{{ $step }}" data-reveal-noun="articles">
            <div class="mx-auto max-w-site px-4 sm:px-6">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div class="flex flex-col gap-3">
                        <p class="{{ $eyebrow }} text-orange-ink">All articles</p>
                        <h2 id="blog-all-heading" class="text-display-lg text-ink">More from the blog</h2>
                    </div>
                    <x-site.button variant="outline" :href="route('get.quotes')">Get a free quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                </div>

                <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6" role="list">
                    @foreach ($rest as $blog)
                        <li class="flex" data-reveal-item>
                            <x-site.blog-card :blog="$blog" class="w-full" />
                        </li>
                    @endforeach
                </ul>

                @if ($rest->count() > $step)
                    <div class="mt-12 flex flex-col items-center gap-4" data-reveal-footer hidden>
                        <p class="text-body-sm text-ink-muted" aria-live="polite" data-reveal-status>Showing {{ $step }} of {{ $rest->count() }} articles</p>
                        <div class="h-1.5 w-56 overflow-hidden rounded-full bg-line" aria-hidden="true">
                            <div class="h-full rounded-full bg-orange transition-[width] duration-500 ease-out" style="width: {{ round($step / $rest->count() * 100) }}%" data-reveal-bar></div>
                        </div>
                        <x-site.button variant="secondary" data-reveal-more>Show more articles <x-site.icon name="chevron-down" :size="18" /></x-site.button>
                    </div>
                @endif
            </div>
        </section>
    @endif

    @include('site.sections.cta', ['quoteHref' => route('get.quotes')])
@endsection
