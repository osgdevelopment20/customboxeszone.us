{{--
    Button / link button from the design system.
    <x-site.button href="{{ route('get.quotes') }}">Get a quote</x-site.button>
    <x-site.button variant="outline" size="sm" type="submit">Send</x-site.button>
    Variants: primary (orange, once per view) · secondary (navy) · outline · text
              · light (white, on dark bands) · outline-light (white outline, on dark bands).
    Sizes: sm · md · lg.
    href="#quote" renders a <button data-scroll-to="quote"> that scrolls there without a #fragment in the URL.
--}}
@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'type' => 'button', 'block' => false])
@php
    $variants = [
        'primary' => 'border-transparent bg-orange text-on-orange shadow-glow hover:bg-orange-hover hover:-translate-y-0.5',
        'secondary' => 'border-transparent bg-navy text-ink-inverse hover:bg-navy-deep hover:-translate-y-0.5',
        'outline' => 'border-navy bg-paper text-navy hover:bg-navy-tint',
        'light' => 'border-transparent bg-white text-navy-deep hover:bg-navy-tint hover:-translate-y-0.5',
        'outline-light' => 'border-white/40 bg-white/5 text-white hover:border-white hover:bg-white/10',
        'text' => 'border-transparent text-navy underline decoration-1 underline-offset-4 hover:decoration-2',
    ];
    $sizes = $variant === 'text'
        ? ['sm' => 'min-h-9 px-1 text-[14px] leading-5', 'md' => 'min-h-9 px-1 text-button', 'lg' => 'min-h-11 px-1 text-[16px] leading-6 font-semibold']
        : ['sm' => 'min-h-9 px-4 text-[14px] leading-5 font-semibold', 'md' => 'min-h-12 px-6 text-button', 'lg' => 'min-h-14 px-8 text-[16px] leading-6 font-semibold'];
    $classes = implode(' ', [
        'inline-flex items-center justify-center gap-2 rounded-full border-[1.5px] font-sans whitespace-nowrap cursor-pointer',
        'transition duration-200 ease-out disabled:pointer-events-none disabled:opacity-45 aria-disabled:pointer-events-none aria-disabled:opacity-45',
        $variant === 'text' ? '' : 'no-underline',
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
        $block ? 'flex w-full' : '',
    ]);
@endphp
@php
    // href="#quote" etc. becomes a scroll button (site.js initCleanAnchors), so the URL never gets a #fragment.
    $scrollTo = is_string($href) && strlen($href) > 1 && str_starts_with($href, '#') ? substr($href, 1) : null;
@endphp
@if ($href && ! $scrollTo)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@elseif ($scrollTo)
    <button type="button" data-scroll-to="{{ $scrollTo }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
