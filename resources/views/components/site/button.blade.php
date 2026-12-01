{{--
    Button / link button from the design system.
    <x-site.button href="{{ route('get.quotes') }}">Get a quote</x-site.button>
    <x-site.button variant="outline" size="sm" type="submit">Send</x-site.button>
    Variants: primary (orange, once per view) · secondary (navy) · outline · text.  Sizes: sm · md · lg.
--}}
@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'type' => 'button', 'block' => false])
@php
    $variants = [
        'primary' => 'border-transparent bg-orange text-on-orange hover:bg-orange-hover',
        'secondary' => 'border-transparent bg-navy text-ink-inverse hover:bg-navy-deep',
        'outline' => 'border-navy bg-paper text-navy hover:bg-navy-tint',
        'text' => 'border-transparent text-navy underline decoration-1 underline-offset-4 hover:decoration-2',
    ];
    $sizes = $variant === 'text'
        ? ['sm' => 'min-h-9 px-1 text-[14px] leading-5', 'md' => 'min-h-9 px-1 text-button', 'lg' => 'min-h-11 px-1 text-[16px] leading-6 font-semibold']
        : ['sm' => 'min-h-9 px-4 text-[14px] leading-5 font-semibold', 'md' => 'min-h-11 px-6 text-button', 'lg' => 'min-h-13 px-8 text-[16px] leading-6 font-semibold'];
    $classes = implode(' ', [
        'inline-flex items-center justify-center gap-2 rounded-sm border-[1.5px] font-sans whitespace-nowrap cursor-pointer',
        'transition-colors duration-150 ease-out disabled:pointer-events-none disabled:opacity-45 aria-disabled:pointer-events-none aria-disabled:opacity-45',
        $variant === 'text' ? '' : 'no-underline',
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
        $block ? 'flex w-full' : '',
    ]);
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
