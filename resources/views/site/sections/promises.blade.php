{{-- The six promises as a compact strip with hairline dividers. --}}
@php
    $promises = [
        ['palette', 'Free design', 'In-house designers, no cost', 'bg-orange-tint text-orange-ink'],
        ['truck', 'Free shipping', 'Boxes ship flat', 'bg-teal-tint text-teal-ink'],
        ['layers', 'Low minimum', 'From 100 boxes', 'bg-navy-tint text-navy'],
        ['clock', 'Quick turnaround', '8–12 business days', 'bg-orange-tint text-orange-ink'],
        ['ruler', 'Any size & style', 'Made to your dimensions', 'bg-teal-tint text-teal-ink'],
        ['tag', 'No extra charges', 'Die cutting & gluing included', 'bg-navy-tint text-navy'],
    ];
@endphp
<section class="border-y border-line bg-paper-alt" aria-label="Included with every order">
    <ul class="mx-auto grid max-w-site grid-cols-2 gap-px bg-line sm:grid-cols-3 xl:grid-cols-6">
        @foreach ($promises as [$icon, $title, $detail, $tone])
            <li class="flex items-center gap-3 bg-paper-alt px-4 py-5 sm:px-5">
                <span class="grid size-11 shrink-0 place-items-center rounded-[12px] {{ $tone }}"><x-site.icon :name="$icon" :size="22" /></span>
                <span class="min-w-0">
                    <span class="block text-[14px] leading-5 font-semibold text-ink">{{ $title }}</span>
                    <span class="block text-[12px] leading-4 text-ink-muted">{{ $detail }}</span>
                </span>
            </li>
        @endforeach
    </ul>
</section>
