{{-- Checkout (redesign): contact details, then the cart becomes an order. --}}
@php
    $eyebrow = 'font-mono text-eyebrow uppercase';
    $count = count($items);
    $invalid = fn ($field) => $errors->has($field) ? 'aria-invalid=true aria-describedby=co-' . $field . '-error' : '';
@endphp
<div>
    <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-5">
        <div class="flex min-w-0 flex-col gap-2">
            <p class="{{ $eyebrow }} text-orange-ink">Step 3 of 3</p>
            <h1 class="text-display-lg text-ink">Checkout</h1>
            <p class="text-body-lg text-ink-muted">Confirm your contact details and we’ll send your custom quote. No payment is taken now.</p>
        </div>
        @include('livewire.site.partials.flow-steps', ['current' => 3])
    </div>

    @if (session()->has('error'))
        <div role="alert" class="mt-6 grid grid-cols-[20px_minmax(0,1fr)] gap-3 rounded-md bg-danger-tint p-3.5">
            <x-site.icon name="circle-alert" class="mt-0.5 text-danger" />
            <p class="text-[15px] leading-[22px] text-ink">{{ session('error') }}</p>
        </div>
    @endif

    @if (! $count)
        <div class="mt-8 rounded-xl bg-paper px-6 py-14 text-center shadow-card ring-1 ring-line">
            <span class="mx-auto grid size-16 place-items-center rounded-full bg-orange-tint text-orange-ink"><x-site.icon name="shopping-cart" :size="30" :stroke="1.5" /></span>
            <h2 class="mt-5 text-display-sm text-ink">Nothing to check out</h2>
            <p class="mt-2 text-body text-ink-muted">Your cart is empty. Add a box to continue.</p>
            <div class="mt-6"><x-site.button :href="route('allproducts')">Browse all products <x-site.icon name="arrow-right" :size="18" /></x-site.button></div>
        </div>
    @else
        <div class="mt-8 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_400px] lg:gap-8">
            {{-- Details form --}}
            <form wire:submit.prevent="placeOrder" novalidate class="flex flex-col gap-6 rounded-lg bg-paper p-5 shadow-card ring-1 ring-line sm:p-8">
                <div class="flex items-center gap-3">
                    <span class="grid size-11 shrink-0 place-items-center rounded-[12px] bg-orange-tint text-orange-ink"><x-site.icon name="mail" :size="22" /></span>
                    <div class="min-w-0">
                        <h2 class="text-display-xs text-ink">Your details</h2>
                        <p class="mt-0.5 text-[14px] leading-5 text-ink-muted">We’ll use these to send your quote and confirm the artwork.</p>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 sm:gap-x-4">
                    <x-site.field label="Full name" for="co-name" required :error="$errors->first('name')">
                        <input type="text" id="co-name" wire:model.lazy="name" value="{{ $name }}" autocomplete="name" placeholder="Your name" class="cbz-input" {{ $invalid('name') }}>
                    </x-site.field>
                    <x-site.field label="Email" for="co-email" required :error="$errors->first('email')">
                        <input type="email" id="co-email" wire:model.lazy="email" value="{{ $email }}" autocomplete="email" placeholder="you@brand.com" class="cbz-input" {{ $invalid('email') }}>
                    </x-site.field>
                    <x-site.field label="Phone" for="co-phone" required :error="$errors->first('phone')" class="sm:col-span-2" hint="So we can confirm your order details faster.">
                        <input type="tel" id="co-phone" wire:model.lazy="phone" value="{{ $phone }}" autocomplete="tel" placeholder="(555) 010-0199" class="cbz-input" {{ $invalid('phone') }} @unless ($errors->has('phone')) aria-describedby="co-phone-hint" @endunless>
                    </x-site.field>
                    <x-site.field label="Order notes (optional)" for="co-notes" :error="$errors->first('notes')" class="sm:col-span-2" hint="Finishes, materials, deadlines, delivery address: anything that helps us quote accurately.">
                        <textarea id="co-notes" rows="5" wire:model.defer="notes" class="cbz-input" placeholder="e.g. Matte lamination with gold foil logo, needed by March 15, ship to Austin, TX" {{ $invalid('notes') }} @unless ($errors->has('notes')) aria-describedby="co-notes-hint" @endunless>{{ $notes }}</textarea>
                    </x-site.field>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-line pt-6 sm:flex-row sm:items-center sm:justify-between">
                    <x-site.button variant="text" :href="route('cart.quote')"><x-site.icon name="arrow-left" :size="18" />Back to cart</x-site.button>
                    <x-site.button type="submit" size="lg" wire:loading.attr="disabled" wire:target="placeOrder">
                        <span wire:loading.remove wire:target="placeOrder" class="inline-flex items-center gap-2"><x-site.icon name="shield-check" :size="20" />Submit quote request</span>
                        <span wire:loading.inline-flex wire:target="placeOrder" class="items-center gap-2"><x-site.icon name="loader" :size="20" class="animate-spin" />Submitting…</span>
                    </x-site.button>
                </div>

                <p class="flex items-start gap-2 text-[13px] leading-5 text-ink-muted">
                    <x-site.icon name="lock" :size="16" class="mt-0.5 text-teal-ink" />
                    <span>Your details are used only to prepare your quote. We never share them. Final price, shipping cost, production time and artwork proof are confirmed before payment.</span>
                </p>
            </form>

            {{-- Order summary --}}
            <aside class="flex flex-col gap-5 lg:sticky lg:top-28" aria-label="Order summary">
                <div class="flex flex-col gap-5 rounded-lg bg-paper p-6 shadow-card ring-1 ring-line">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-display-xs text-ink">Order summary</h2>
                        <a href="{{ route('cart.quote') }}" class="inline-flex items-center gap-1.5 text-[14px] leading-5 font-semibold text-navy no-underline hover:underline"><x-site.icon name="pencil" :size="15" />Edit cart</a>
                    </div>
                    <ul class="flex flex-col divide-y divide-line">
                        @foreach ($items as $rowId => $item)
                            @php
                                $dimensions = array_filter([$item['length'] ?? null, $item['width'] ?? null, $item['height'] ?? null]);
                                $units = ($item['units'] ?? '') === 'inches' ? 'in' : ($item['units'] ?? '');
                            @endphp
                            <li class="grid grid-cols-[56px_minmax(0,1fr)] gap-3 py-3 first:pt-0 last:pb-0" wire:key="summary-{{ $rowId }}">
                                <span class="block aspect-square overflow-hidden rounded-sm bg-paper-alt ring-1 ring-line">
                                    @if (! empty($item['image']))
                                        <img src="{{ $item['image'] }}" alt="" width="56" height="56" loading="lazy" decoding="async" class="size-full object-cover">
                                    @else
                                        <span class="grid size-full place-items-center text-line-input"><x-site.icon name="package" :size="22" :stroke="1.25" /></span>
                                    @endif
                                </span>
                                <span class="flex min-w-0 flex-col gap-0.5">
                                    <span class="text-[15px] leading-5 font-semibold text-ink">{{ $item['product_title'] ?: $item['product_name'] }}</span>
                                    @if (! empty($item['category']))
                                        <span class="text-[12px] leading-4 text-ink-muted">{{ $item['category'] }}</span>
                                    @endif
                                    <span class="font-mono text-[12px] leading-[18px] text-ink-muted tabular-nums">
                                        @if (count($dimensions)){{ implode(' × ', $dimensions) }} {{ $units }} · @endif{{ number_format($item['quantity']) }} units
                                    </span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                    <dl class="flex flex-col border-t border-line pt-2 text-[15px] leading-[22px]">
                        <div class="flex items-center justify-between gap-4 py-2">
                            <dt class="text-ink-muted">Products</dt>
                            <dd class="font-mono font-medium text-ink tabular-nums">{{ $count }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-2">
                            <dt class="text-ink-muted">Total units</dt>
                            <dd class="font-mono font-medium text-ink tabular-nums">{{ number_format($totalQuantity) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-2">
                            <dt class="text-ink-muted">Pricing</dt>
                            <dd class="rounded-full bg-teal-tint px-2.5 py-0.5 text-[13px] leading-5 font-semibold text-teal-ink">Custom quote</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-lg bg-navy-deep p-6 text-white" data-surface="dark">
                    <p class="{{ $eyebrow }} text-orange">What happens next</p>
                    <ol class="mt-4 flex flex-col gap-4">
                        @foreach ([['A specialist reviews your boxes', 'Sizes, materials and artwork are checked by a person, not a bot.'], ['Your quote arrives within 24 hours', 'Full pricing for every box, by email.'], ['Free 3D proof before payment', 'Nothing is printed until you approve it.']] as $i => [$title, $text])
                            <li class="grid grid-cols-[28px_minmax(0,1fr)] gap-3">
                                <span class="grid size-7 place-items-center rounded-full bg-white/10 font-mono text-[12px] font-semibold text-orange ring-1 ring-white/15">{{ $i + 1 }}</span>
                                <span>
                                    <span class="block text-[15px] leading-5 font-semibold">{{ $title }}</span>
                                    <span class="mt-0.5 block text-[13px] leading-[18px] text-ink-inverse-muted">{{ $text }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </aside>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            fetch('https://ipinfo.io/json?token=a31372f75ab60a')
                .then(function (response) { return response.json(); })
                .then(function (data) {
                    if (window.Livewire) {
                        window.Livewire.emit('locationDetected', {
                            ip: data.ip,
                            city: data.city,
                            region: data.region,
                            country: data.country,
                            postal: data.postal
                        });
                    }
                })
                .catch(function () { /* location is optional */ });
        });
    </script>
</div>
