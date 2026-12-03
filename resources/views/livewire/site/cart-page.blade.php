{{-- Cart (redesign): review, adjust and remove configured boxes before checkout. --}}
@php
    $eyebrow = 'font-mono text-eyebrow uppercase';
    $count = count($items);
@endphp
<div>
    <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-5">
        <div class="flex min-w-0 flex-col gap-2">
            @if ($count)
                <p class="{{ $eyebrow }} text-orange-ink">Step 2 of 3</p>
            @endif
            <h1 class="text-display-lg text-ink">Your cart</h1>
            <p class="text-body-lg text-ink-muted">
                @if ($count)
                    {{ $count }} {{ Str::plural('box', $count) }} configured · {{ number_format($totalQuantity) }} units in total
                @else
                    Review your configured boxes before requesting a final quote.
                @endif
            </p>
        </div>
        @if ($count)
            @include('livewire.site.partials.flow-steps', ['current' => 2])
        @endif
    </div>

    <div class="mt-6 flex flex-col gap-3 empty:hidden">
        @if (session()->has('cart_success'))
            <div role="status" class="grid grid-cols-[20px_minmax(0,1fr)] gap-3 rounded-md bg-success-tint p-3.5">
                <x-site.icon name="circle-check" class="mt-0.5 text-success" />
                <p class="text-[15px] leading-[22px] text-ink">{{ session('cart_success') }}</p>
            </div>
        @endif
        @if ($notice)
            <div role="status" wire:key="cart-notice" class="grid grid-cols-[20px_minmax(0,1fr)] gap-3 rounded-md bg-navy-tint p-3.5">
                <x-site.icon name="info" class="mt-0.5 text-navy" />
                <p class="text-[15px] leading-[22px] text-ink">{{ $notice }}</p>
            </div>
        @endif
    </div>

    @if (! $count)
        {{-- Empty state --}}
        @php
            $groups = \App\Models\Category::where('parent_id', 0)->active()->where('by_industry', 1)
                ->select('id', 'name', 'slug')->orderBy('name')->take(10)->get();
        @endphp
        <div class="relative isolate mt-8 overflow-hidden rounded-xl bg-paper px-6 py-14 text-center shadow-card ring-1 ring-line sm:px-10 sm:py-20">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 [mask-image:radial-gradient(ellipse_60%_70%_at_50%_0%,black,transparent_75%)]">
                <div class="cbz-dieline-art absolute inset-0 bg-teal opacity-20"></div>
            </div>
            <span class="mx-auto grid size-20 place-items-center rounded-full bg-orange-tint text-orange-ink shadow-raise"><x-site.icon name="shopping-cart" :size="36" :stroke="1.5" /></span>
            <h2 class="mt-6 text-display-md text-ink">Your cart is empty</h2>
            <p class="mx-auto mt-3 max-w-xl text-body-lg text-ink-muted">Browse our packaging range, set your size and quantity, then add it here to request one combined quote for everything.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <x-site.button :href="route('allproducts')">Browse all products <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                <x-site.button variant="outline" :href="route('get.quotes')">Get a custom quote</x-site.button>
            </div>
            @if ($groups->isNotEmpty())
                <div class="mx-auto mt-12 max-w-3xl border-t border-line pt-8">
                    <p class="{{ $eyebrow }} text-ink-muted">Popular categories</p>
                    <ul class="mt-4 flex flex-wrap justify-center gap-2">
                        @foreach ($groups as $group)
                            <li>
                                <a href="{{ route('page', $group->slug) }}" class="inline-flex items-center gap-1.5 rounded-full bg-paper px-4 py-2 text-[14px] leading-5 font-semibold text-ink no-underline ring-1 ring-line transition hover:bg-navy hover:text-white hover:ring-navy">
                                    {{ $group->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @else
        <div class="mt-8 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_380px] lg:gap-8">
            {{-- Line items --}}
            <ul class="flex flex-col gap-4" aria-label="Boxes in your cart">
                @foreach ($items as $rowId => $item)
                    @php
                        $title = $item['product_title'] ?: $item['product_name'];
                        $dimensions = array_filter([$item['length'] ?? null, $item['width'] ?? null, $item['height'] ?? null]);
                        $artCount = count($item['artwork'] ?? []);
                        $url = ! empty($item['product_slug']) ? route('page', $item['product_slug']) : null;
                    @endphp
                    <li class="grid grid-cols-[76px_minmax(0,1fr)] gap-4 rounded-lg bg-paper p-4 shadow-raise ring-1 ring-line sm:grid-cols-[120px_minmax(0,1fr)] sm:gap-6 sm:p-5" wire:key="cart-row-{{ $rowId }}">
                        <{{ $url ? 'a' : 'span' }} @if ($url) href="{{ $url }}" tabindex="-1" @endif class="block aspect-square overflow-hidden rounded-md bg-paper-alt ring-1 ring-line" aria-hidden="true">
                            @if (! empty($item['image']))
                                <img src="{{ $item['image'] }}" alt="" width="120" height="120" loading="lazy" decoding="async" class="size-full object-cover">
                            @else
                                <span class="grid size-full place-items-center text-line-input"><x-site.icon name="package" :size="32" :stroke="1.25" /></span>
                            @endif
                        </{{ $url ? 'a' : 'span' }}>

                        <div class="flex min-w-0 flex-col gap-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 flex-col gap-1.5">
                                    @if (! empty($item['category']))
                                        <span class="w-fit rounded-full bg-orange-tint px-2.5 py-0.5 text-[12px] leading-4 font-semibold text-orange-ink">{{ $item['category'] }}</span>
                                    @endif
                                    @if ($url)
                                        <a href="{{ $url }}" class="font-display text-[18px] leading-6 font-semibold text-ink no-underline hover:text-navy hover:underline sm:text-[20px] sm:leading-7">{{ $title }}</a>
                                    @else
                                        <span class="font-display text-[18px] leading-6 font-semibold text-ink sm:text-[20px] sm:leading-7">{{ $title }}</span>
                                    @endif
                                </div>
                                <button type="button" wire:click="remove('{{ $rowId }}')" wire:loading.attr="disabled" wire:target="remove('{{ $rowId }}')"
                                        class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-full px-2.5 py-1.5 text-[13px] leading-5 font-semibold text-ink-muted transition hover:bg-danger-tint hover:text-danger disabled:opacity-50"
                                        aria-label="Remove {{ $title }} from cart">
                                    <x-site.icon name="trash-2" :size="16" /><span class="max-sm:sr-only">Remove</span>
                                </button>
                            </div>

                            <dl class="flex flex-wrap gap-2 text-[13px] leading-5">
                                <div class="inline-flex items-center gap-2 rounded-sm bg-paper-alt px-3 py-1.5">
                                    <dt class="inline-flex items-center gap-1.5 text-ink-muted"><x-site.icon name="ruler" :size="15" />Size</dt>
                                    <dd class="font-mono font-medium text-ink tabular-nums">
                                        @if (count($dimensions))
                                            {{ implode(' × ', $dimensions) }} {{ ($item['units'] ?? '') === 'inches' ? 'in' : ($item['units'] ?? '') }}
                                        @else
                                            <span class="font-sans text-ink-muted">To be confirmed</span>
                                        @endif
                                    </dd>
                                </div>
                                <div class="inline-flex items-center gap-2 rounded-sm bg-paper-alt px-3 py-1.5">
                                    <dt class="inline-flex items-center gap-1.5 text-ink-muted"><x-site.icon name="paperclip" :size="15" />Artwork</dt>
                                    <dd class="font-medium text-ink">{{ $artCount ? $artCount . ' ' . Str::plural('file', $artCount) : 'None yet' }}</dd>
                                </div>
                            </dl>

                            <div class="flex flex-wrap items-end gap-3">
                                <div class="flex flex-col gap-1.5">
                                    <label for="qty-{{ $rowId }}" class="text-[13px] leading-[18px] font-semibold text-ink">Quantity</label>
                                    <div class="flex w-44 items-stretch overflow-hidden rounded-sm border border-line-input bg-paper focus-within:border-navy focus-within:outline-2 focus-within:outline-offset-1 focus-within:outline-navy" data-stepper>
                                        <button type="button" class="grid w-11 shrink-0 cursor-pointer place-items-center text-ink-muted hover:bg-paper-alt hover:text-ink" data-step="-50" aria-label="Decrease quantity by 50"><x-site.icon name="minus" :size="18" :stroke="2" /></button>
                                        <input type="number" min="1" inputmode="numeric" id="qty-{{ $rowId }}" wire:model.defer="quantities.{{ $rowId }}"
                                               value="{{ $quantities[$rowId] ?? $item['quantity'] }}"
                                               class="min-h-11 w-full min-w-0 border-x border-line bg-transparent text-center font-mono text-[16px] font-medium text-ink tabular-nums outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                                        <button type="button" class="grid w-11 shrink-0 cursor-pointer place-items-center text-ink-muted hover:bg-paper-alt hover:text-ink" data-step="50" aria-label="Increase quantity by 50"><x-site.icon name="plus" :size="18" :stroke="2" /></button>
                                    </div>
                                </div>
                                <x-site.button variant="outline" size="sm" class="min-h-11" wire:click="updateRow('{{ $rowId }}')" wire:loading.attr="disabled" wire:target="updateRow('{{ $rowId }}')">
                                    <span wire:loading.remove wire:target="updateRow('{{ $rowId }}')" class="inline-flex items-center gap-1.5"><x-site.icon name="refresh-cw" :size="15" />Update</span>
                                    <span wire:loading.inline-flex wire:target="updateRow('{{ $rowId }}')" class="items-center gap-1.5"><x-site.icon name="loader" :size="15" class="animate-spin" />Updating…</span>
                                </x-site.button>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            {{-- Summary --}}
            <aside class="lg:sticky lg:top-28" aria-label="Cart summary">
                <div class="flex flex-col gap-5 rounded-lg bg-paper p-6 shadow-card ring-1 ring-line">
                    <h2 class="text-display-xs text-ink">Order summary</h2>
                    <dl class="flex flex-col text-[15px] leading-[22px]">
                        <div class="flex items-center justify-between gap-4 py-2.5">
                            <dt class="text-ink-muted">Products</dt>
                            <dd class="font-mono font-medium text-ink tabular-nums">{{ $count }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 border-t border-line py-2.5">
                            <dt class="text-ink-muted">Total units</dt>
                            <dd class="font-mono font-medium text-ink tabular-nums">{{ number_format($totalQuantity) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 border-t border-line py-2.5">
                            <dt class="text-ink-muted">Pricing</dt>
                            <dd class="rounded-full bg-teal-tint px-2.5 py-0.5 text-[13px] leading-5 font-semibold text-teal-ink">Custom quote</dd>
                        </div>
                    </dl>
                    <p class="rounded-md bg-paper-alt p-3.5 text-[13px] leading-5 text-ink-muted">Every box is priced to your exact specification. Submit your order and a specialist will send a full quote within 24 hours. No payment is taken now.</p>

                    <div class="flex flex-col gap-2.5">
                        <x-site.button block wire:click="checkout" wire:loading.attr="disabled" wire:target="checkout">
                            <span wire:loading.remove wire:target="checkout" class="inline-flex items-center gap-2">Proceed to checkout <x-site.icon name="arrow-right" :size="18" /></span>
                            <span wire:loading.inline-flex wire:target="checkout" class="items-center gap-2"><x-site.icon name="loader" :size="18" class="animate-spin" />Loading…</span>
                        </x-site.button>
                        <x-site.button variant="outline" block :href="route('allproducts')"><x-site.icon name="arrow-left" :size="18" />Continue shopping</x-site.button>
                    </div>

                    @if ($confirmingClear)
                        <div role="alertdialog" aria-label="Confirm clearing the cart" class="flex flex-col gap-3 rounded-md bg-danger-tint p-4">
                            <p class="text-[14px] leading-5 font-medium text-ink">Remove all {{ $count }} {{ Str::plural('item', $count) }} from your cart?</p>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" wire:click="clear" class="inline-flex min-h-9 cursor-pointer items-center rounded-full bg-danger px-4 text-[14px] leading-5 font-semibold text-white hover:opacity-90">Yes, clear cart</button>
                                <button type="button" wire:click="cancelClear" class="inline-flex min-h-9 cursor-pointer items-center rounded-full bg-paper px-4 text-[14px] leading-5 font-semibold text-ink ring-1 ring-line hover:bg-paper-alt">Keep items</button>
                            </div>
                        </div>
                    @else
                        <button type="button" wire:click="confirmClear" class="inline-flex cursor-pointer items-center justify-center gap-1.5 self-center rounded-full px-3 py-1.5 text-[14px] leading-5 font-semibold text-ink-muted hover:bg-paper-alt hover:text-ink">
                            <x-site.icon name="trash-2" :size="16" />Clear cart
                        </button>
                    @endif

                    <ul class="flex flex-col gap-2 border-t border-line pt-5 text-[13px] leading-[18px] text-ink-muted">
                        @foreach (['Free design support', 'No die & plate charges', 'Response within 24 hours'] as $point)
                            <li class="flex items-start gap-2"><x-site.icon name="check" :size="16" :stroke="2.25" class="mt-px text-teal-ink" />{{ $point }}</li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    @endif
</div>
