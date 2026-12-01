{{--
    Product card: one box style in a grid. The whole card is one link (the name stretches over it).
    <x-site.product-card :product="$product" :category="$category->name" />

    As on the legacy site, the "back" image is the primary photo and the "front" image
    fades in on hover; a product with only one image shows that one.
--}}
@props(['product', 'category' => null, 'eager' => false])
@php
    $front = $product->getMedia('product_front_image')->first();
    $back = $product->getMedia('product_back_image')->first();
    $primary = $back ?? $front;
    $secondary = $back ? $front : null;
    $name = $product->product_name;
    $url = route('page', $product->slug);
@endphp
<article {{ $attributes->merge(['class' => 'group relative flex min-w-0 flex-col rounded-md border border-line bg-paper transition-colors duration-150 hover:border-navy']) }}>
    <div class="relative aspect-square max-w-full overflow-hidden rounded-t-md bg-paper-alt">
        @if ($primary)
            <img src="{{ $primary->getUrl('s') }}" alt="{{ $primary->name ?: $name }}" width="280" height="280"
                 loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" class="absolute inset-0 size-full object-cover">
        @else
            <x-site.icon name="package" :size="56" :stroke="1.25" class="absolute inset-0 m-auto text-line-input" />
        @endif
        @if ($secondary)
            <img src="{{ $secondary->getUrl('s') }}" alt="" width="280" height="280" loading="lazy" decoding="async"
                 class="absolute inset-0 size-full object-cover opacity-0 transition-opacity duration-200 group-hover:opacity-100">
        @endif
    </div>
    <div class="flex flex-1 flex-col gap-1 p-4">
        @if ($category)
            <p class="font-mono text-[11px] leading-4 font-semibold tracking-[0.08em] text-ink-muted uppercase">{{ $category }}</p>
        @endif
        <h3 class="font-sans text-title text-ink">
            <a href="{{ $url }}" title="{{ $product->product_title ?? $name }}"
               class="text-inherit no-underline after:absolute after:inset-0 after:rounded-md focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:outline-offset-2 focus-visible:after:outline-navy">{{ $name }}</a>
        </h3>
    </div>
    <div class="flex items-center justify-between border-t border-line px-4 py-3 text-label text-navy" aria-hidden="true">
        Get a quote
        <x-site.icon name="arrow-right" :size="18" class="transition-transform duration-150 group-hover:translate-x-0.5" />
    </div>
</article>
