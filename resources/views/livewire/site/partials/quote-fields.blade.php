{{--
    The full custom-quote form, shared by GetQuoteForm (/get-quotes) and GetCheckoutForm (/instant-quote).
    Both components have the same properties and a saveQuote() action. Params: $withReferrer (bool).
--}}
@php
    $invalid = fn ($field) => $errors->has($field) ? 'aria-invalid=true aria-describedby=q-' . str_replace('.', '-', $field) . '-error' : '';
    $smLabel = 'text-label text-ink';
    $section = 'flex flex-col gap-5 border-t border-line pt-7';
    $sectionFirst = 'flex flex-col gap-5';
    $num = 'grid size-8 shrink-0 place-items-center rounded-full bg-navy font-mono text-[13px] font-semibold text-white';
    $selectWrap = 'relative';
    $chev = 'pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-ink-muted';

    $printing = ['1 Color Printing', '2 Color Printing', '3 Color Printing', '4 Color Printing', '4/1 Color Printing', '4/2 Color Printing', '4/3 Color Printing', '4/4 Color Printing', 'Full Color Printing', 'Need Consultation', 'No Printing'];
    $styles = ['Straight Tuck Box', 'Reverse Tuck Box', 'Auto Lock Tuck Top', 'Seal-End Box', 'Mailer Box', 'Pillow Box', 'Sleeve Box', 'Display Box', 'Dispenser Box', 'Gable Box', 'Hang Tab Box', 'Hexagon Box', 'Pyramid Box'];
    $stocks = ['12pt Cardboard Stock', '14pt Cardboard Stock', '16pt Cardboard Stock', '18pt Cardboard Stock', '20pt Cardboard Stock', '22pt Cardboard Stock', '24pt Cardboard Stock', 'Kraft Stock', 'Corrugated Stock', 'Rigid Stock', 'Other'];
    $addons = [
        'option_spot_uv' => 'Spot UV', 'option_foil_stamp' => 'Foil Stamp', 'option_emboss' => 'Emboss', 'option_deboss' => 'Deboss',
        'option_pvc_window' => 'PVC Window', 'option_window_cut_out' => 'Window Cut Out', 'option_inserts' => 'Inserts', 'option_consultation' => 'Need Consultation',
    ];
@endphp

@if (session()->has('error'))
    <div role="alert" class="grid grid-cols-[20px_minmax(0,1fr)] gap-3 rounded-md bg-danger-tint p-3.5">
        <x-site.icon name="circle-alert" class="mt-0.5 text-danger" />
        <p class="text-[15px] leading-[22px] text-ink">{{ session('error') }}</p>
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="grid grid-cols-[20px_minmax(0,1fr)] gap-3 rounded-md bg-danger-tint p-3.5">
        <x-site.icon name="circle-alert" class="mt-0.5 text-danger" />
        <p class="text-[15px] leading-[22px] text-ink">Please check the {{ $errors->count() === 1 ? 'field' : $errors->count() . ' fields' }} marked below.</p>
    </div>
@endif

{{-- 1. Contact --}}
<section class="{{ $sectionFirst }}" aria-labelledby="q-step-1">
    <h3 id="q-step-1" class="flex items-center gap-3 text-display-xs text-ink"><span class="{{ $num }}" aria-hidden="true">1</span>Your details</h3>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <x-site.field label="Name" for="q-name" :error="$errors->first('name')">
            <input id="q-name" type="text" wire:model.lazy="name" autocomplete="name" placeholder="Your name" class="cbz-input" {{ $invalid('name') }}>
        </x-site.field>
        <x-site.field label="Email" for="q-email" required :error="$errors->first('email')">
            <input id="q-email" type="email" wire:model.lazy="email" autocomplete="email" placeholder="you@brand.com" class="cbz-input" aria-required="true" {{ $invalid('email') }}>
        </x-site.field>
        <x-site.field label="Phone" for="q-phone" :error="$errors->first('phone')" class="sm:col-span-2 lg:col-span-1">
            <input id="q-phone" type="tel" wire:model.lazy="phone" autocomplete="tel" placeholder="(555) 010-0199" class="cbz-input" {{ $invalid('phone') }}>
        </x-site.field>
    </div>
</section>

{{-- 2. Box --}}
<section class="{{ $section }}" aria-labelledby="q-step-2">
    <h3 id="q-step-2" class="flex items-center gap-3 text-display-xs text-ink"><span class="{{ $num }}" aria-hidden="true">2</span>Your box</h3>
    <div class="grid gap-4 sm:grid-cols-2">
        <x-site.field label="Product name" for="q-product" :error="$errors->first('product_name')" hint="What goes inside, or the box you saw on our site.">
            <input id="q-product" type="text" wire:model.lazy="product_name" placeholder="e.g. Candle boxes" class="cbz-input" @if ($errors->has('product_name')) {{ $invalid('product_name') }} @else aria-describedby="q-product-hint" @endif>
        </x-site.field>
        <x-site.field label="Box style" for="q-style" :error="$errors->first('box_style')">
            <div class="{{ $selectWrap }}">
                <select id="q-style" wire:model.defer="box_style" class="cbz-input" {{ $invalid('box_style') }}>
                    <option value="">Select box style</option>
                    @foreach ($styles as $option)<option value="{{ $option }}">{{ $option }}</option>@endforeach
                </select>
                <x-site.icon name="chevron-down" :size="18" class="{{ $chev }}" />
            </div>
        </x-site.field>

        {{-- Size: L × W × H with the unit switch --}}
        <div role="group" aria-labelledby="q-size-label" class="flex min-w-0 flex-col gap-2 sm:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <span id="q-size-label" class="{{ $smLabel }}">Box size <span class="font-normal text-ink-muted">(inside dimensions)</span></span>
                <div class="inline-flex gap-0.5 rounded-[9px] border border-line-input bg-paper p-0.5" role="radiogroup" aria-label="Measurement unit">
                    @foreach (['inches' => 'in', 'cm' => 'cm', 'mm' => 'mm'] as $value => $label)
                        <label class="relative block">
                            <input type="radio" name="q-units" value="{{ $value }}" wire:model.defer="units" class="peer absolute inset-0 size-full cursor-pointer opacity-0" aria-label="{{ $value }}">
                            <span class="block min-w-10 rounded-[7px] px-2.5 py-1 text-center font-mono text-[13px] leading-5 font-medium text-ink-muted peer-[:not(:checked):hover]:bg-paper-alt peer-checked:bg-navy peer-checked:text-ink-inverse peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-navy">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-2">
                @foreach ([['length', 'L', 'Length (left to right)'], ['width', 'W', 'Width (front to back)'], ['height', 'H', 'Height (top to bottom)']] as $i => [$field, $axis, $full])
                    @if ($i > 0)
                        <span class="font-mono text-[16px] text-ink-muted" aria-hidden="true">×</span>
                    @endif
                    <div class="relative min-w-0">
                        <label for="q-{{ $field }}" class="sr-only">{{ $full }}</label>
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 font-mono text-[12px] font-semibold text-ink-muted" aria-hidden="true">{{ $axis }}</span>
                        <input id="q-{{ $field }}" type="text" inputmode="decimal" wire:model.defer="{{ $field }}" data-numeric title="{{ $full }}" placeholder="0"
                               class="cbz-input pl-8 font-mono font-medium tabular-nums" {{ $invalid($field) }}>
                    </div>
                @endforeach
            </div>
            <div class="-mt-1 grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)_auto_minmax(0,1fr)] gap-2 font-mono text-[11px] leading-4 text-ink-muted max-sm:hidden" aria-hidden="true">
                <span class="pl-3">Left to right</span><span class="invisible text-[16px] leading-4">×</span><span class="pl-3">Front to back</span><span class="invisible text-[16px] leading-4">×</span><span class="pl-3">Top to bottom</span>
            </div>
            @foreach (['length', 'width', 'height'] as $field)
                @error($field)
                    <p id="q-{{ $field }}-error" class="flex items-start gap-1 text-[13px] leading-[18px] font-medium text-danger"><x-site.icon name="circle-alert" :size="16" class="mt-px" />{{ $message }}</p>
                @enderror
            @endforeach
        </div>

        {{-- Quantities: one required-looking stepper, two optional comparisons --}}
        <div role="group" aria-labelledby="q-qty-label" class="flex min-w-0 flex-col gap-2 sm:col-span-2">
            <span id="q-qty-label" class="{{ $smLabel }}">Quantity <span class="font-normal text-ink-muted">(add up to two more to compare prices)</span></span>
            <div class="grid gap-3 sm:grid-cols-3">
                <div class="flex flex-col gap-1.5">
                    <label for="q-quantity" class="text-[12px] leading-4 font-medium text-ink-muted">Quantity 1</label>
                    <div class="flex items-stretch overflow-hidden rounded-sm border border-line-input bg-paper focus-within:border-navy focus-within:outline-2 focus-within:outline-offset-1 focus-within:outline-navy {{ $errors->has('quantity') ? 'border-danger' : '' }}" data-stepper>
                        <button type="button" class="grid w-11 shrink-0 cursor-pointer place-items-center text-ink-muted hover:bg-paper-alt hover:text-ink" data-step="-50" aria-label="Decrease quantity by 50"><x-site.icon name="minus" :size="18" :stroke="2" /></button>
                        <input id="q-quantity" type="number" min="1" inputmode="numeric" wire:model.defer="quantity" placeholder="100"
                               class="min-h-11 w-full min-w-0 border-x border-line bg-transparent text-center font-mono text-[16px] font-medium text-ink tabular-nums outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" {{ $invalid('quantity') }}>
                        <button type="button" class="grid w-11 shrink-0 cursor-pointer place-items-center text-ink-muted hover:bg-paper-alt hover:text-ink" data-step="50" aria-label="Increase quantity by 50"><x-site.icon name="plus" :size="18" :stroke="2" /></button>
                    </div>
                </div>
                @foreach (['quantity2' => ['Quantity 2', '250'], 'quantity3' => ['Quantity 3', '500']] as $field => [$label, $ph])
                    <div class="flex flex-col gap-1.5">
                        <label for="q-{{ $field }}" class="text-[12px] leading-4 font-medium text-ink-muted">{{ $label }} <span class="font-normal">(optional)</span></label>
                        <input id="q-{{ $field }}" type="number" min="1" inputmode="numeric" wire:model.defer="{{ $field }}" placeholder="{{ $ph }}"
                               class="cbz-input text-center font-mono font-medium tabular-nums [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" {{ $invalid($field) }}>
                    </div>
                @endforeach
            </div>
            @foreach (['quantity', 'quantity2', 'quantity3'] as $field)
                @error($field)
                    <p id="q-{{ $field }}-error" class="flex items-start gap-1 text-[13px] leading-[18px] font-medium text-danger"><x-site.icon name="circle-alert" :size="16" class="mt-px" />{{ $message }}</p>
                @enderror
            @endforeach
        </div>
    </div>
</section>

{{-- 3. Material, print and finishing --}}
<section class="{{ $section }}" aria-labelledby="q-step-3">
    <h3 id="q-step-3" class="flex items-center gap-3 text-display-xs text-ink"><span class="{{ $num }}" aria-hidden="true">3</span>Material, print &amp; finish</h3>
    <div class="grid gap-4 sm:grid-cols-2">
        <x-site.field label="Material stock" for="q-stock" :error="$errors->first('stock')">
            <div class="{{ $selectWrap }}">
                <select id="q-stock" wire:model.defer="stock" class="cbz-input" {{ $invalid('stock') }}>
                    <option value="">Select material stock</option>
                    @foreach ($stocks as $option)<option value="{{ $option }}">{{ $option }}</option>@endforeach
                </select>
                <x-site.icon name="chevron-down" :size="18" class="{{ $chev }}" />
            </div>
        </x-site.field>
        <x-site.field label="Printing" for="q-colors" :error="$errors->first('colors')">
            <div class="{{ $selectWrap }}">
                <select id="q-colors" wire:model.defer="colors" class="cbz-input" {{ $invalid('colors') }}>
                    <option value="">Select printing option</option>
                    @foreach ($printing as $option)<option value="{{ $option }}">{{ $option }}</option>@endforeach
                </select>
                <x-site.icon name="chevron-down" :size="18" class="{{ $chev }}" />
            </div>
        </x-site.field>
    </div>
    <div role="group" aria-labelledby="q-addons-label" class="flex flex-col gap-2.5">
        <span id="q-addons-label" class="{{ $smLabel }}">Add-ons <span class="font-normal text-ink-muted">(choose any)</span></span>
        <div class="flex flex-wrap gap-2">
            @foreach ($addons as $id => $value)
                <label for="{{ $id }}" class="relative inline-flex cursor-pointer">
                    <input type="checkbox" id="{{ $id }}" value="{{ $value }}" wire:model.defer="other_products" name="other_products[]" class="peer absolute inset-0 size-full cursor-pointer opacity-0">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-paper px-4 py-2 text-[14px] leading-5 font-semibold text-ink ring-1 ring-line-input transition peer-hover:ring-navy peer-checked:bg-navy peer-checked:text-white peer-checked:ring-navy peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-navy [&>svg]:hidden peer-checked:[&>svg]:block">
                        <x-site.icon name="check" :size="15" :stroke="2.5" />{{ $value }}
                    </span>
                </label>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. Artwork and notes --}}
<section class="{{ $section }}" aria-labelledby="q-step-4">
    <h3 id="q-step-4" class="flex items-center gap-3 text-display-xs text-ink"><span class="{{ $num }}" aria-hidden="true">4</span>Artwork &amp; notes</h3>
    <div class="flex min-w-0 flex-col gap-2">
        <span class="{{ $smLabel }}">Design / artwork <span class="font-normal text-ink-muted">(optional)</span></span>
        <label class="relative flex cursor-pointer items-center gap-4 rounded-md border-2 border-dashed border-teal bg-teal-tint/40 px-5 py-5 transition-colors duration-150 hover:border-navy hover:bg-navy-tint focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-navy {{ $errors->has('art_design') || $errors->has('art_design.*') ? 'border-danger' : '' }}">
            <input type="file" id="q-art" wire:model="art_design" multiple accept=".jpeg,.jpg,.png,.gif,.pdf,.ai,.psd,.cdr,.webp,.svg"
                   class="absolute inset-0 size-full cursor-pointer opacity-0" aria-describedby="q-art-types">
            <span class="grid size-12 shrink-0 place-items-center rounded-full bg-paper text-teal-ink shadow-raise"><x-site.icon name="upload" :size="22" /></span>
            <span class="min-w-0">
                <span class="block text-[15px] leading-[22px] font-semibold text-ink">
                    <span wire:loading.remove wire:target="art_design">Drop artwork or <span class="text-navy underline underline-offset-[3px]">browse files</span></span>
                    <span wire:loading wire:target="art_design">Uploading…</span>
                </span>
                <span id="q-art-types" class="block font-mono text-[11px] leading-4 text-ink-muted">JPEG, PNG, PDF, AI, PSD, CDR, WEBP, SVG · up to 10 files</span>
            </span>
        </label>
        @error('art_design')
            <p class="flex items-start gap-1 text-[13px] leading-[18px] font-medium text-danger"><x-site.icon name="circle-alert" :size="16" class="mt-px" />{{ $message }}</p>
        @enderror
        @if (is_array($art_design) && count($art_design))
            <ul class="flex flex-col gap-2" wire:loading.remove wire:target="art_design">
                @foreach ($art_design as $i => $file)
                    @php
                        $fileError = $errors->first('art_design.' . $i);
                        $fileName = method_exists($file, 'getClientOriginalName') ? $file->getClientOriginalName() : 'File ' . ($i + 1);
                    @endphp
                    <li class="grid grid-cols-[20px_minmax(0,1fr)_auto] items-center gap-3 rounded-sm bg-paper-alt py-1.5 pl-3 pr-1.5" wire:key="q-art-{{ $i }}">
                        <x-site.icon :name="$fileError ? 'circle-x' : 'circle-check'" class="{{ $fileError ? 'text-danger' : 'text-success' }}" />
                        <span class="min-w-0">
                            <span class="block font-mono text-[12px] leading-[18px] font-medium break-all text-ink">{{ $fileName }}</span>
                            <span class="block text-[12px] leading-4 {{ $fileError ? 'text-danger' : 'text-ink-muted' }}">
                                {{ $fileError ?: (method_exists($file, 'getSize') ? number_format($file->getSize() / 1048576, 1) . ' MB · Uploaded' : 'Uploaded') }}
                            </span>
                        </span>
                        <button type="button" wire:click="removeArtwork({{ $i }})" class="inline-grid size-8 cursor-pointer place-items-center rounded-full text-ink-muted hover:bg-paper hover:text-ink" aria-label="Remove {{ $fileName }}">
                            <x-site.icon name="x" :size="18" />
                        </button>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    <x-site.field label="Additional notes (optional)" for="q-notes" :error="$errors->first('notes')">
        <textarea id="q-notes" rows="4" wire:model.defer="notes" placeholder="Finishes, inserts, deadlines, anything that helps us quote accurately." class="cbz-input" {{ $invalid('notes') }}></textarea>
    </x-site.field>
</section>

@if ($withReferrer ?? false)
    {{-- Tracks the referring page; GetQuoteForm validates and saves it. --}}
    <input type="hidden" id="referrer_page" wire:model="referrer_page" name="referrer_page" value="">
@endif

<div class="flex flex-col gap-5 border-t border-line pt-7">
    <x-site.button type="submit" size="lg" block wire:loading.attr="disabled" wire:target="saveQuote,art_design">
        <span wire:loading.remove wire:target="saveQuote" class="inline-flex items-center gap-2">Get my free quote <x-site.icon name="arrow-right" :size="20" /></span>
        <span wire:loading.inline-flex wire:target="saveQuote" class="items-center gap-2"><x-site.icon name="loader" :size="20" class="animate-spin" />Sending…</span>
    </x-site.button>
    <ul class="grid gap-x-4 gap-y-2 text-[13px] leading-[18px] text-ink-muted sm:grid-cols-2">
        @foreach (['Free design support', 'No die & plate charges', 'Response within 24 hours', 'Price, shipping and timing confirmed before payment'] as $point)
            <li class="flex items-start gap-2"><x-site.icon name="check" :size="16" :stroke="2.25" class="mt-px text-teal-ink" />{{ $point }}</li>
        @endforeach
    </ul>
</div>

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
                        location: data.loc,
                        timezone: data.timezone,
                        postal: data.postal
                    });
                }
            })
            .catch(function () { /* location is optional */ });
    });
</script>
