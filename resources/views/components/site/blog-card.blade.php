{{--
    Blog card: one article in a grid. The whole card is one link (the title stretches over it).
    <x-site.blog-card :blog="$blog" />
--}}
@props(['blog', 'eager' => false, 'heading' => 'h3'])
@php
    $url = route('blog.detail', $blog->slug);
    $image = $blog->blog_image_url;
    $date = $blog->posted_date ? \Illuminate\Support\Carbon::parse($blog->posted_date) : null;
    $excerpt = trim(strip_tags(html_entity_decode((string) ($blog->blog_sdis ?: $blog->meta_description))));
@endphp
<article {{ $attributes->merge(['class' => 'group relative flex min-w-0 flex-col overflow-hidden rounded-md bg-paper ring-1 ring-line transition duration-300 ease-out hover:-translate-y-1 hover:shadow-lift hover:ring-transparent']) }}>
    <div class="relative aspect-2/1 overflow-hidden bg-paper-alt">
        @if ($image)
            {{-- Non-eager cards get their src after page load (site.js initDeferredImages) so they never compete with the hero image. --}}
            <img @if ($eager) src="{{ $image }}" loading="eager" @else src="{{ blank_image_src() }}" data-defer-src="{{ $image }}" loading="lazy" @endif
                 alt="{{ $blog->blog_img_title ?: $blog->title }}" width="800" height="400" decoding="async"
                 class="absolute inset-0 size-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
        @else
            <x-site.icon name="package" :size="48" :stroke="1.25" class="absolute inset-0 m-auto text-line-input" />
        @endif
    </div>
    <div class="flex flex-1 flex-col gap-2.5 p-5 sm:p-6">
        @if ($date)
            <time datetime="{{ $date->toDateString() }}" class="font-mono text-[12px] leading-4 font-medium tracking-[0.06em] text-ink-muted uppercase">{{ $date->format('M j, Y') }}</time>
        @endif
        <{{ $heading }} class="font-display text-[19px] leading-6 font-semibold text-ink">
            <a href="{{ $url }}" title="{{ $blog->title }}"
               class="text-inherit no-underline after:absolute after:inset-0 after:rounded-md focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:outline-offset-2 focus-visible:after:outline-navy">{{ $blog->title }}</a>
        </{{ $heading }}>
        @if ($excerpt !== '')
            <p class="line-clamp-3 text-[14px] leading-[22px] text-ink-muted">{{ $excerpt }}</p>
        @endif
        <span class="mt-auto inline-flex items-center gap-1.5 pt-2 text-[14px] leading-5 font-semibold text-navy" aria-hidden="true">
            Read article <x-site.icon name="arrow-right" :size="16" :stroke="2" class="transition-transform duration-200 group-hover:translate-x-0.5" />
        </span>
    </div>
</article>
