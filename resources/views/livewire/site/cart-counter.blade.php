<div>
    <a href="{{ route('cart.quote') }}"
       class="relative inline-grid size-11 place-items-center rounded-full text-ink no-underline hover:bg-paper-alt"
       title="{{ $count ? $count . ' ' . Str::plural('item', $count) . ', ' . number_format($totalQuantity) . ' units' : 'Your cart is empty' }}"
       aria-label="Cart, {{ $count }} {{ Str::plural('item', $count) }}">
        <x-site.icon name="shopping-cart" :size="24" />
        @if ($count > 0)
            <span class="absolute right-0 top-0.5 min-w-5 rounded-full bg-orange px-1.5 text-center font-mono text-[11px] leading-5 font-semibold text-on-orange">{{ $count > 99 ? '99+' : $count }}</span>
        @endif
    </a>
</div>
