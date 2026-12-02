{{--
    Product page order box (redesign). One specification, two actions:
    "Get instant quote" submits a quote, "Add to cart" parks it for checkout.
--}}
@php
    $invalid = fn ($field) => $errors->has($field) ? 'aria-invalid=true aria-describedby=o-' . $field . '-error' : '';
    $smLabel = 'text-[13px] leading-[18px] font-semibold text-ink';
@endphp
<div>
    <form wire:submit.prevent="getInstantQuote" novalidate
          class="flex flex-col gap-5 rounded-lg bg-paper p-5 text-ink shadow-card ring-1 ring-line sm:p-6">
        <div class="flex items-center gap-3">
            <span class="grid size-11 shrink-0 place-items-center rounded-[12px] bg-orange-tint text-orange-ink"><x-site.icon name="package" :size="24" /></span>
            <div class="min-w-0">
                <h2 class="text-[22px] leading-[26px] font-semibold tracking-[-0.005em] text-ink">Get an instant custom quote</h2>
                <p class="mt-0.5 text-[13px] leading-[18px] text-ink-muted">Free pricing for your size and quantity. No payment is collected here.</p>
            </div>
        </div>

        @if (session()->has('error'))
            <div role="alert" class="grid grid-cols-[20px_minmax(0,1fr)] gap-3 rounded-md bg-danger-tint p-3">
                <x-site.icon name="circle-alert" class="mt-0.5 text-danger" />
                <p class="text-[14px] leading-5 text-ink">{{ session('error') }}</p>
            </div>
        @endif

        <div class="grid gap-3.5 sm:grid-cols-2 sm:gap-x-3">
            <x-site.field size="sm" label="Name" for="o-name" :error="$errors->first('name')">
                <input id="o-name" type="text" wire:model.defer="name" autocomplete="name" placeholder="Your name" class="cbz-input" {{ $invalid('name') }}>
            </x-site.field>

            <x-site.field size="sm" label="Email" for="o-email" required :error="$errors->first('email')">
                <input id="o-email" type="email" wire:model.defer="email" autocomplete="email" placeholder="you@brand.com" class="cbz-input" {{ $invalid('email') }}>
            </x-site.field>

            <x-site.field size="sm" label="Phone" for="o-phone" :error="$errors->first('phone')">
                <input id="o-phone" type="tel" wire:model.defer="phone" autocomplete="tel" placeholder="(555) 010-0199" class="cbz-input" {{ $invalid('phone') }}>
            </x-site.field>

            {{-- Quantity stepper (site.js handles [data-stepper]) --}}
            <x-site.field size="sm" label="Quantity" for="o-quantity" required :error="$errors->first('quantity')">
                <div class="flex items-stretch overflow-hidden rounded-sm border border-line-input bg-paper focus-within:border-navy focus-within:outline-2 focus-within:outline-offset-1 focus-within:outline-navy" data-stepper>
                    <button type="button" class="grid w-11 shrink-0 cursor-pointer place-items-center text-ink-muted hover:bg-paper-alt hover:text-ink" data-step="-50" aria-label="Decrease quantity by 50"><x-site.icon name="minus" :size="18" :stroke="2" /></button>
                    <input id="o-quantity" type="number" min="1" inputmode="numeric" wire:model.defer="quantity"
                           class="min-h-11 w-full min-w-0 border-x border-line bg-transparent text-center font-mono text-[16px] font-medium text-ink tabular-nums outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" {{ $invalid('quantity') }}>
                    <button type="button" class="grid w-11 shrink-0 cursor-pointer place-items-center text-ink-muted hover:bg-paper-alt hover:text-ink" data-step="50" aria-label="Increase quantity by 50"><x-site.icon name="plus" :size="18" :stroke="2" /></button>
                </div>
            </x-site.field>

            {{-- Box size: L × W × H with the unit switch --}}
            <div role="group" aria-labelledby="o-size-label" class="flex min-w-0 flex-col gap-1.5 sm:col-span-2">
                <div class="flex items-center justify-between gap-3">
                    <span id="o-size-label" class="{{ $smLabel }}">Box size <span class="font-normal text-ink-muted">(inside, optional)</span></span>
                    <div class="inline-flex gap-0.5 rounded-[9px] border border-line-input bg-paper p-0.5" role="radiogroup" aria-label="Unit">
                        @foreach (['inches' => 'in', 'cm' => 'cm', 'mm' => 'mm'] as $value => $label)
                            <label class="relative block">
                                <input type="radio" name="o-units" value="{{ $value }}" wire:model.defer="units" class="peer absolute inset-0 size-full cursor-pointer opacity-0" aria-label="{{ $value }}">
                                <span class="block min-w-9 rounded-[7px] px-2 py-0.5 text-center font-mono text-[12px] leading-5 font-medium text-ink-muted peer-[:not(:checked):hover]:bg-paper-alt peer-checked:bg-navy peer-checked:text-ink-inverse peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-navy">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-1.5">
                    @foreach ([['length', 'L', 'Length (left to right)'], ['width', 'W', 'Width (front to back)'], ['height', 'H', 'Height (top to bottom)']] as $i => [$field, $axis, $full])
                        @if ($i > 0)
                            <span class="font-mono text-[15px] text-ink-muted" aria-hidden="true">×</span>
                        @endif
                        <div class="relative min-w-0">
                            <label for="o-{{ $field }}" class="sr-only">{{ $full }}</label>
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 font-mono text-[12px] font-semibold text-ink-muted" aria-hidden="true">{{ $axis }}</span>
                            <input id="o-{{ $field }}" type="text" inputmode="decimal" wire:model.defer="{{ $field }}" data-numeric title="{{ $full }}"
                                   class="cbz-input pl-8 font-mono font-medium tabular-nums" {{ $invalid($field) }}>
                        </div>
                    @endforeach
                </div>
                @foreach (['length', 'width', 'height'] as $field)
                    @error($field)
                        <p id="o-{{ $field }}-error" class="flex items-start gap-1 text-[13px] leading-[18px] font-medium text-danger"><x-site.icon name="circle-alert" :size="16" class="mt-px" />{{ $message }}</p>
                    @enderror
                @endforeach
            </div>

            {{-- Artwork: the dashed teal border is the die-line fold line --}}
            <div class="flex min-w-0 flex-col gap-1.5 sm:col-span-2">
                <span class="{{ $smLabel }}">Design / artwork <span class="font-normal text-ink-muted">(optional)</span></span>
                <label class="relative flex cursor-pointer items-center gap-3 rounded-md border-2 border-dashed border-teal bg-teal-tint/40 px-4 py-3 transition-colors duration-150 hover:border-navy hover:bg-navy-tint focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-navy">
                    <input type="file" wire:model="artwork" multiple accept=".jpg,.jpeg,.png,.gif,.webp,.svg,.pdf,.ai,.psd,.cdr"
                           class="absolute inset-0 size-full cursor-pointer opacity-0" aria-describedby="o-art-types">
                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-paper text-teal-ink shadow-raise"><x-site.icon name="upload" :size="20" /></span>
                    <span class="min-w-0">
                        <span class="block text-[14px] leading-5 font-semibold text-ink">
                            <span wire:loading.remove wire:target="artwork">Drop artwork or <span class="text-navy underline underline-offset-[3px]">browse files</span></span>
                            <span wire:loading wire:target="artwork">Uploading…</span>
                        </span>
                        <span id="o-art-types" class="block font-mono text-[11px] leading-4 text-ink-muted">JPG, PNG, PDF, AI, PSD, CDR, SVG · up to 10 files, 20 MB each</span>
                    </span>
                </label>
                @error('artwork')
                    <p class="flex items-start gap-1 text-[13px] leading-[18px] font-medium text-danger"><x-site.icon name="circle-alert" :size="16" class="mt-px" />{{ $message }}</p>
                @enderror
                @if (is_array($artwork) && count($artwork))
                    <ul class="flex flex-col gap-2" wire:loading.remove wire:target="artwork">
                        @foreach ($artwork as $i => $file)
                            @php $fileError = $errors->first('artwork.' . $i); @endphp
                            <li class="grid grid-cols-[20px_minmax(0,1fr)_auto] items-center gap-3 rounded-sm bg-paper-alt py-1.5 pl-3 pr-1.5" wire:key="o-art-{{ $i }}">
                                <x-site.icon :name="$fileError ? 'circle-x' : 'circle-check'" class="{{ $fileError ? 'text-danger' : 'text-success' }}" />
                                <span class="min-w-0">
                                    <span class="block font-mono text-[12px] leading-[18px] font-medium break-all text-ink">{{ method_exists($file, 'getClientOriginalName') ? $file->getClientOriginalName() : 'File ' . ($i + 1) }}</span>
                                    <span class="block text-[12px] leading-4 {{ $fileError ? 'text-danger' : 'text-ink-muted' }}">
                                        {{ $fileError ?: (method_exists($file, 'getSize') ? number_format($file->getSize() / 1048576, 1) . ' MB · Uploaded' : 'Uploaded') }}
                                    </span>
                                </span>
                                <button type="button" wire:click="removeArtwork({{ $i }})" class="inline-grid size-8 cursor-pointer place-items-center rounded-full text-ink-muted hover:bg-paper hover:text-ink"
                                        aria-label="Remove {{ method_exists($file, 'getClientOriginalName') ? $file->getClientOriginalName() : 'file' }}">
                                    <x-site.icon name="x" :size="18" />
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="grid gap-2.5 sm:grid-cols-2">
            <x-site.button type="submit" block wire:loading.attr="disabled" wire:target="getInstantQuote,addToCart,artwork">
                <span wire:loading.remove wire:target="getInstantQuote" class="inline-flex items-center gap-2">Get instant quote <x-site.icon name="arrow-right" :size="18" /></span>
                <span wire:loading.inline-flex wire:target="getInstantQuote" class="items-center gap-2"><x-site.icon name="loader" :size="18" class="animate-spin" />Sending…</span>
            </x-site.button>
            <x-site.button variant="secondary" block wire:click="addToCart" wire:loading.attr="disabled" wire:target="getInstantQuote,addToCart,artwork">
                <span wire:loading.remove wire:target="addToCart" class="inline-flex items-center gap-2"><x-site.icon name="shopping-cart" :size="18" />Add to cart</span>
                <span wire:loading.inline-flex wire:target="addToCart" class="items-center gap-2"><x-site.icon name="loader" :size="18" class="animate-spin" />Adding…</span>
            </x-site.button>
        </div>

        <ul class="grid gap-x-4 gap-y-2 border-t border-line pt-4 text-[13px] leading-[18px] text-ink-muted sm:grid-cols-2">
            @foreach (['Free design support', 'No die & plate charges', 'Response within 24 hours', 'Price, shipping and timing confirmed before payment'] as $point)
                <li class="flex items-start gap-2"><x-site.icon name="check" :size="16" :stroke="2.25" class="mt-px text-teal-ink" />{{ $point }}</li>
            @endforeach
        </ul>
    </form>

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
                .catch(function () {});
        });
    </script>
</div>
