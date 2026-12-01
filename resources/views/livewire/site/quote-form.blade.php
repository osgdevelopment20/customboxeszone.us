{{--
    Quote panel (redesign). Same component and bindings as livewire/get-quote-for-product-page.
    Compact layout so the whole form fits in one screen: paired fields, the two quantities
    in one field, and L / W / H prefixes inside the size inputs instead of separate labels.
--}}
@php
    $invalid = fn ($field) => $errors->has($field) ? 'aria-invalid=true aria-describedby=q-' . $field . '-error' : '';
    $smLabel = 'text-[13px] leading-[18px] font-semibold text-ink';
@endphp
<div>
    <form wire:submit.prevent="saveQuote" novalidate
          class="flex flex-col gap-5 rounded-lg bg-paper p-5 text-ink shadow-overlay ring-1 ring-black/5 sm:p-6">
        <div class="flex items-center gap-3">
            <span class="grid size-11 shrink-0 place-items-center rounded-[12px] bg-orange-tint text-orange-ink"><x-site.icon name="package" :size="24" /></span>
            <div class="min-w-0">
                <h2 class="text-[22px] leading-[26px] font-semibold tracking-[-0.005em] text-ink">Get an instant custom quote</h2>
                <p class="mt-0.5 text-[13px] leading-[18px] text-ink-muted">Free design help and a 3D proof before printing.</p>
            </div>
        </div>

        @if (session()->has('error'))
            <div role="alert" class="grid grid-cols-[20px_minmax(0,1fr)] gap-3 rounded-md bg-danger-tint p-3">
                <x-site.icon name="circle-alert" class="mt-0.5 text-danger" />
                <div>
                    <p class="text-[14px] leading-5 font-semibold text-danger">We couldn't send your request</p>
                    <p class="text-[13px] leading-[18px] text-ink">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <div class="grid gap-3.5 sm:grid-cols-2 sm:gap-x-3">
            <x-site.field size="sm" label="Name" for="q-name" :error="$errors->first('name')">
                <input id="q-name" type="text" wire:model.lazy="name" autocomplete="name" placeholder="Your name" class="cbz-input" {{ $invalid('name') }}>
            </x-site.field>

            <x-site.field size="sm" label="Email" for="q-email" required :error="$errors->first('email')">
                <input id="q-email" type="email" wire:model.lazy="email" autocomplete="email" required placeholder="you@brand.com" class="cbz-input" {{ $invalid('email') }}>
            </x-site.field>

            <x-site.field size="sm" label="Phone" for="q-phone" :error="$errors->first('phone')">
                <input id="q-phone" type="tel" wire:model.lazy="phone" autocomplete="tel" placeholder="(555) 010-0199" class="cbz-input" {{ $invalid('phone') }}>
            </x-site.field>

            {{-- Quantity and an optional second quantity to compare, side by side in one field --}}
            <div class="flex min-w-0 flex-col gap-1.5">
                <div class="flex items-baseline justify-between gap-2">
                    <label for="q-quantity" class="{{ $smLabel }}">Quantity</label>
                    <span class="text-[12px] leading-4 text-ink-muted">Required</span>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <input id="q-quantity" type="text" inputmode="numeric" wire:model.lazy="quantity" placeholder="500"
                           class="cbz-input font-mono font-medium tabular-nums" {{ $invalid('quantity') }}>
                    <label for="q-quantity2" class="sr-only">Second quantity to compare (optional)</label>
                    <input id="q-quantity2" type="text" inputmode="numeric" wire:model.lazy="quantity2" placeholder="2nd qty" title="Optional: a second quantity to compare"
                           class="cbz-input font-mono font-medium tabular-nums" {{ $invalid('quantity2') }}>
                </div>
                @if ($errors->has('quantity') || $errors->has('quantity2'))
                    <p id="{{ $errors->has('quantity') ? 'q-quantity-error' : 'q-quantity2-error' }}" class="flex items-start gap-1 text-[13px] leading-[18px] font-medium text-danger">
                        <x-site.icon name="circle-alert" :size="16" class="mt-px" />
                        <span>{{ $errors->first('quantity') ?: $errors->first('quantity2') }}</span>
                    </p>
                @endif
            </div>

            {{-- Box size: L × W × H with the unit switch on the label row --}}
            <div role="group" aria-labelledby="q-size-label" class="flex min-w-0 flex-col gap-1.5 sm:col-span-2">
                <div class="flex items-center justify-between gap-3">
                    <span id="q-size-label" class="{{ $smLabel }}">Box size <span class="font-normal text-ink-muted">(inside)</span></span>
                    <div class="inline-flex gap-0.5 rounded-[9px] border border-line-input bg-paper p-0.5" role="radiogroup" aria-label="Unit">
                        @foreach (['inches' => 'in', 'cm' => 'cm', 'mm' => 'mm'] as $value => $label)
                            <label class="relative block">
                                <input type="radio" name="q-units" value="{{ $value }}" wire:model="units" class="peer absolute inset-0 size-full cursor-pointer opacity-0" aria-label="{{ $value }}">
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
                            <label for="q-{{ $field }}" class="sr-only">{{ $full }}</label>
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 font-mono text-[12px] font-semibold text-ink-muted" aria-hidden="true">{{ $axis }}</span>
                            <input id="q-{{ $field }}" type="text" inputmode="decimal" wire:model.lazy="{{ $field }}" data-numeric title="{{ $full }}"
                                   class="cbz-input pl-8 font-mono font-medium tabular-nums">
                        </div>
                    @endforeach
                </div>
            </div>

            @if ($withArtwork)
                {{-- Artwork upload: the dashed teal border is the die-line fold line --}}
                <div class="flex min-w-0 flex-col gap-1.5 sm:col-span-2">
                    <span class="{{ $smLabel }}">Artwork</span>
                    <label class="relative flex cursor-pointer items-center gap-3 rounded-md border-2 border-dashed border-teal bg-teal-tint/40 px-4 py-3 transition-colors duration-150 hover:border-navy hover:bg-navy-tint focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-navy">
                        <input type="file" wire:model="art_design" multiple accept=".ai,.pdf,.psd,.cdr,.svg,.png,.jpg,.jpeg,.gif,.webp"
                               class="absolute inset-0 size-full cursor-pointer opacity-0" aria-describedby="q-art-types">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-paper text-teal-ink shadow-raise"><x-site.icon name="upload" :size="20" /></span>
                        <span class="min-w-0">
                            <span class="block text-[14px] leading-5 font-semibold text-ink">
                                <span wire:loading.remove wire:target="art_design">Drop artwork or <span class="text-navy underline underline-offset-[3px]">browse files</span></span>
                                <span wire:loading wire:target="art_design">Uploading…</span>
                            </span>
                            <span id="q-art-types" class="block font-mono text-[11px] leading-4 text-ink-muted">AI, PDF, PSD, CDR, SVG, PNG, JPG, GIF, WEBP · up to 10</span>
                        </span>
                    </label>

                    @if ($errors->has('art_design'))
                        <p class="flex items-start gap-1 text-[13px] leading-[18px] font-medium text-danger"><x-site.icon name="circle-alert" :size="16" class="mt-px" />{{ $errors->first('art_design') }}</p>
                    @endif

                    @if (is_array($art_design) && count($art_design))
                        <ul class="flex flex-col gap-2">
                            @foreach ($art_design as $i => $file)
                                @php($fileError = $errors->first('art_design.' . $i))
                                <li class="grid grid-cols-[20px_minmax(0,1fr)_auto] items-center gap-3 rounded-sm bg-paper-alt py-1.5 pl-3 pr-1.5" wire:key="art-{{ $i }}">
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
            @endif

            <x-site.field size="sm" label="Notes" for="q-notes" class="sm:col-span-2" :error="$errors->first('notes')">
                <textarea id="q-notes" rows="2" wire:model.lazy="notes" placeholder="Style, stock or finish, e.g. mailer box, gold foil logo" class="cbz-input min-h-[68px]" {{ $invalid('notes') }}></textarea>
            </x-site.field>
        </div>

        <div class="flex flex-col gap-2.5">
            <x-site.button type="submit" block wire:loading.attr="disabled" wire:target="saveQuote,art_design">
                <span wire:loading.remove wire:target="saveQuote" class="inline-flex items-center gap-2">Get my quote <x-site.icon name="arrow-right" :size="18" /></span>
                <span wire:loading.inline-flex wire:target="saveQuote" class="items-center gap-2"><x-site.icon name="loader" :size="18" class="animate-spin" />Sending…</span>
            </x-site.button>
            <p class="text-center text-caption text-ink-muted">Minimum run: 100 boxes · Mylar bags from 1,000</p>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            fetch('https://ipinfo.io/json?token=a31372f75ab60a')
                .then(function (response) { return response.json(); })
                .then(function (data) {
                    Livewire.emit('locationDetected', {
                        ip: data.ip,
                        city: data.city,
                        region: data.region,
                        country: data.country,
                        location: data.loc,
                        timezone: data.timezone,
                        postal: data.postal
                    });
                })
                .catch(function () {});
        });
    </script>
</div>
