{{--
    Category card: a box style (sub-category) in a grid. The whole card is one link.
    <x-site.category-card :category="$sub" />
--}}
@props(['category', 'eager' => false])
@php
    $media = $category->getMedia('category_img')->first();
    $url = route('page', $category->slug);
@endphp
<article {{ $attributes->merge(['class' => 'group relative flex min-w-0 flex-col overflow-hidden rounded-md bg-paper ring-1 ring-line transition duration-300 ease-out hover:-translate-y-1 hover:shadow-lift hover:ring-transparent']) }}>
    <div class="relative aspect-square max-w-full overflow-hidden bg-paper-alt">
        @if ($media)
            <img src="{{ $media->getUrl('l') }}" alt="{{ $media->name ?: $category->name }}" width="440" height="440"
                 loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async"
                 class="absolute inset-0 size-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
        @else
            <x-site.icon name="package" :size="56" :stroke="1.25" class="absolute inset-0 m-auto text-line-input" />
        @endif
    </div>
    <div class="flex flex-1 items-center justify-between gap-3 px-4 py-4 sm:px-5">
        <div class="min-w-0">
            <h3 class="font-sans text-[15px] leading-[21px] font-semibold text-ink sm:text-title">
                <a href="{{ $url }}" title="{{ $category->title ?: $category->name }}"
                   class="text-inherit no-underline after:absolute after:inset-0 after:rounded-md focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:outline-offset-2 focus-visible:after:outline-navy">{{ $category->name }}</a>
            </h3>
            <p class="mt-0.5 text-[13px] leading-[18px] text-ink-muted">View styles</p>
        </div>
        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-navy-tint text-navy transition-colors duration-200 group-hover:bg-orange group-hover:text-on-orange" aria-hidden="true">
            <x-site.icon name="arrow-right" :size="18" :stroke="2" class="transition-transform duration-200 group-hover:translate-x-0.5" />
        </span>
    </div>
</article>
