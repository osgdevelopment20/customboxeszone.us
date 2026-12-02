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
<article {{ $attributes->merge(['class' => 'group relative flex min-w-0 flex-col overflow-hidden rounded-md bg-paper ring-1 ring-line transition duration-300 ease-out hover:-translate-y-1 hover:shadow-lift hover:ring-transparent']) }}>
    <div class="relative aspect-square max-w-full overflow-hidden bg-paper-alt">
        @if ($primary)
            <img src="{{ $primary->getUrl('s') }}" alt="{{ $primary->name ?: $name }}" width="280" height="280"
                 loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async"
                 class="absolute inset-0 size-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
        @else
            <x-site.icon name="package" :size="56" :stroke="1.25" class="absolute inset-0 m-auto text-line-input" />
        @endif
        @if ($secondary)
            <img src="{{ $secondary->getUrl('s') }}" alt="" width="280" height="280" loading="lazy" decoding="async"
                 class="absolute inset-0 size-full object-cover opacity-0 transition duration-500 ease-out group-hover:scale-105 group-hover:opacity-100">
        @endif
        @if ($category)
            <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 font-mono text-[10.5px] leading-4 font-semibold tracking-[0.08em] text-ink uppercase shadow-raise backdrop-blur">{{ $category }}</span>
        @endif
    </div>
    <div class="flex flex-1 items-center justify-between gap-3 px-4 py-4 sm:px-5">
        <h3 class="font-sans text-[15px] leading-[21px] font-semibold text-ink sm:text-title">
            <a href="{{ $url }}" title="{{ $product->product_title ?? $name }}"
               class="text-inherit no-underline after:absolute after:inset-0 after:rounded-md focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:outline-offset-2 focus-visible:after:outline-navy">{{ $name }}</a>
        </h3>
        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-navy-tint text-navy transition-colors duration-200 group-hover:bg-orange group-hover:text-on-orange" aria-hidden="true">
            <x-site.icon name="arrow-right" :size="18" :stroke="2" class="transition-transform duration-200 group-hover:translate-x-0.5" />
        </span>
    </div>
</article>
