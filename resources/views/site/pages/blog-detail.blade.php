{{-- Blog article: header with the featured image, the article beside a sticky sidebar, then more articles. --}}
@extends('site.layouts.app')

@section('schema')
    {!! $blogSchema ?? '' !!}
@endsection

@section('content')
@php
    $eyebrow = 'font-mono text-eyebrow uppercase';
    $body = clean_editor_html($blog->blog_ldis);
    $date = $blog->posted_date ? \Illuminate\Support\Carbon::parse($blog->posted_date) : null;
    $minutes = max(1, (int) ceil(str_word_count(strip_tags($body)) / 220));
    $author = in_array(trim((string) $blog->author_name), ['', 'CustomBoxesZone'], true) ? config('app.name') : $blog->author_name;
    $image = $blog->blog_image_url;

    $others = $recent_blog->where('id', '!=', $blog->id)->values();
    $sidebarPosts = $others->take(5);
    $morePosts = $others->slice(5)->take(3)->values();
    if ($morePosts->count() < 3) {
        $morePosts = $others->take(3);
    }

    $phone = trim((string) sys_settings('phone'));
    $tel = preg_replace('/[^0-9+]/', '', $phone);
@endphp

<article>
    {{-- ===================== HEADER ===================== --}}
    <header class="relative isolate bg-paper">
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[520px] bg-linear-to-b from-paper-alt to-paper"></div>
        <div class="mx-auto max-w-site px-4 pt-6 sm:px-6">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] leading-5 text-ink-muted">
                    <li class="inline-flex items-center gap-2"><a href="{{ route('index') }}" class="text-ink-muted no-underline hover:text-navy hover:underline">Home</a></li>
                    <li class="inline-flex items-center gap-2"><x-site.icon name="chevron-right" :size="14" class="text-line-input" /><a href="{{ route('blog.page') }}" class="text-ink-muted no-underline hover:text-navy hover:underline">Blog</a></li>
                    <li class="inline-flex min-w-0 items-center gap-2 max-sm:hidden"><x-site.icon name="chevron-right" :size="14" class="shrink-0 text-line-input" /><span aria-current="page" class="font-medium text-ink">{{ $blog->title }}</span></li>
                </ol>
            </nav>

            <div class="mx-auto mt-10 flex max-w-3xl flex-col items-center gap-5 text-center lg:mt-14">
                <a href="{{ route('blog.page') }}" class="inline-flex items-center rounded-full bg-orange-tint px-3 py-1 text-[13px] leading-5 font-semibold text-orange-ink no-underline hover:bg-orange hover:text-on-orange">Packaging blog</a>
                <h1 class="text-display-lg text-ink">{{ $blog->title }}</h1>
                <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-[14px] leading-5 text-ink-muted">
                    <span class="inline-flex items-center gap-2">
                        <span class="grid size-8 place-items-center rounded-full bg-navy text-[12px] font-semibold text-white" aria-hidden="true">CB</span>
                        <span>By <span class="font-semibold text-ink">{{ $author }}</span></span>
                    </span>
                    @if ($date)
                        <span class="inline-flex items-center gap-1.5"><x-site.icon name="clock" :size="15" class="text-teal-ink" /><time datetime="{{ $date->toDateString() }}">{{ $date->format('F j, Y') }}</time></span>
                    @endif
                    <span class="inline-flex items-center gap-1.5"><x-site.icon name="layers" :size="15" class="text-teal-ink" />{{ $minutes }} min read</span>
                </div>
            </div>

            @if ($image)
                <figure class="mx-auto mt-10 max-w-[800px] overflow-hidden rounded-lg bg-paper-alt shadow-card ring-1 ring-line">
                    <img src="{{ $image }}" alt="{{ $blog->blog_img_title ?: $blog->title }}" title="{{ $blog->title }}" width="800" height="400"
                         loading="eager" fetchpriority="high" decoding="async" class="block h-auto w-full">
                </figure>
            @endif
        </div>
    </header>

    {{-- ===================== BODY + SIDEBAR ===================== --}}
    <div class="mx-auto grid max-w-site gap-12 px-4 py-14 sm:px-6 lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-16 lg:py-20">
        <div class="cbz-prose min-w-0 text-[17px] leading-[29px] lg:justify-self-end">
            {!! $body !!}
        </div>

        <aside class="flex min-w-0 flex-col gap-6 lg:sticky lg:top-28 lg:self-start" aria-label="More from Custom Boxes Zone">
            <div class="relative isolate overflow-hidden rounded-lg bg-navy-deep p-7 text-white" data-surface="dark">
                <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-20 -z-10 size-56 rounded-full bg-navy opacity-80 blur-3xl"></div>
                <p class="{{ $eyebrow }} text-orange">Custom packaging</p>
                <h2 class="mt-3 text-display-sm text-white">Need boxes like these?</h2>
                <p class="mt-2 text-body-sm text-ink-inverse-muted">Tell us your size and quantity. We’ll reply with pricing and a free 3D proof, no obligation.</p>
                <div class="mt-6 flex flex-col gap-3">
                    <x-site.button variant="primary" block :href="route('get.quotes')">Get a free quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                    @if ($phone)
                        <x-site.button variant="outline-light" block :href="'tel:' . $tel"><x-site.icon name="phone" :size="18" />{{ $phone }}</x-site.button>
                    @endif
                </div>
            </div>

            @if ($sidebarPosts->isNotEmpty())
                <div class="rounded-lg bg-paper p-6 ring-1 ring-line">
                    <h2 class="text-display-xs text-ink">Recent articles</h2>
                    <ul class="mt-4 flex flex-col divide-y divide-line" role="list">
                        @foreach ($sidebarPosts as $post)
                            <li class="group relative flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                <span class="relative size-16 shrink-0 overflow-hidden rounded-sm bg-paper-alt">
                                    @if ($post->blog_image_url)
                                        <img src="{{ $post->blog_image_url }}" alt="" width="64" height="64" loading="lazy" decoding="async"
                                             class="size-full object-cover transition-transform duration-500 ease-out group-hover:scale-110">
                                    @endif
                                </span>
                                <span class="min-w-0">
                                    <a href="{{ route('blog.detail', $post->slug) }}" class="line-clamp-2 text-[14px] leading-5 font-semibold text-ink no-underline after:absolute after:inset-0 group-hover:text-navy group-hover:underline">{{ $post->title }}</a>
                                    @if ($post->posted_date)
                                        <span class="mt-1 block text-[12px] leading-4 text-ink-muted">{{ \Illuminate\Support\Carbon::parse($post->posted_date)->format('M j, Y') }}</span>
                                    @endif
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
</article>

    {{-- ===================== KEEP READING ===================== --}}
    @if ($morePosts->isNotEmpty())
        <section class="bg-paper-alt py-16 lg:py-20" aria-labelledby="keep-reading-heading">
            <div class="mx-auto max-w-site px-4 sm:px-6">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div class="flex flex-col gap-3">
                        <p class="{{ $eyebrow }} text-orange-ink">Keep reading</p>
                        <h2 id="keep-reading-heading" class="text-display-lg text-ink">More from the blog</h2>
                    </div>
                    <x-site.button variant="outline" :href="route('blog.page')">All articles <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                </div>
                <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6" role="list">
                    @foreach ($morePosts as $post)
                        <li class="flex @if ($loop->last) sm:max-lg:hidden @endif"><x-site.blog-card :blog="$post" class="w-full" /></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @include('site.sections.cta', ['quoteHref' => route('get.quotes')])
@endsection
