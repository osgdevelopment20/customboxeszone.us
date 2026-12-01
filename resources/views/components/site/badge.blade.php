{{--
    Badge: one to three words of fact. Status tones always carry an icon.
    <x-site.badge tone="teal" icon="leaf">Eco-friendly</x-site.badge>
--}}
@props(['tone' => 'neutral', 'icon' => null])
@php
    $tones = [
        'neutral' => 'bg-paper-alt text-ink-muted',
        'navy' => 'bg-navy-tint text-navy',
        'orange' => 'bg-orange-tint text-orange-ink',
        'teal' => 'bg-teal-tint text-teal-ink',
        'success' => 'bg-success-tint text-success',
        'warning' => 'bg-warning-tint text-warning',
        'danger' => 'bg-danger-tint text-danger',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex min-h-6 items-center gap-1 whitespace-nowrap rounded-sm px-2 text-[12px] leading-4 font-semibold ' . ($tones[$tone] ?? $tones['neutral'])]) }}>
    @if ($icon)<x-site.icon :name="$icon" :size="14" :stroke="2" />@endif
    {{ $slot }}
</span>
