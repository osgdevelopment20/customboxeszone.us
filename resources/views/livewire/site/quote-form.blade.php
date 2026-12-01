{{-- Quote panel (redesign). Same component and bindings as livewire/get-quote-for-product-page. --}}
@php
    $invalid = fn ($field) => $errors->has($field) ? 'aria-invalid=true aria-describedby=q-' . $field . '-error' : '';
@endphp
<div>
    <form wire:submit.prevent="saveQuote" novalidate
          class="flex flex-col gap-6 rounded-lg bg-paper p-5 text-ink shadow-overlay ring-1 ring-black/5 sm:p-8">
        <div class="flex items-start gap-4">
            <span class="grid size-12 shrink-0 place-items-center rounded-[14px] bg-orange-tint text-orange-ink"><x-site.icon name="package" :size="26" /></span>
            <div class="flex flex-col gap-1">
                <h2 class="text-display-sm text-ink">Get an instant custom quote</h2>
                <p class="text-body-sm text-ink-muted">Free design support and a 3D proof before anything is printed.</p>
            </div>
        </div>

        @if (session()->has('error'))
            <div role="alert" class="grid grid-cols-[20px_minmax(0,1fr)] gap-3 rounded-md bg-danger-tint p-4">
                <x-site.icon name="circle-alert" class="mt-0.5 text-danger" />
                <div>
                    <p class="text-[15px] leading-[22px] font-semibold text-danger">We couldn't send your request</p>
                    <p class="text-body-sm text-ink">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <x-site.field label="Name" for="q-name" :error="$errors->first('name')">
                <input id="q-name" type="text" wire:model.lazy="name" autocomplete="name" class="cbz-input" {{ $invalid('name') }}>
            </x-site.field>

            <x-site.field label="Email" for="q-email" required :error="$errors->first('email')">
                <input id="q-email" type="email" wire:model.lazy="email" autocomplete="email" required class="cbz-input" {{ $invalid('email') }}>
            </x-site.field>

            <x-site.field label="Phone" for="q-phone" class="sm:col-span-2" :error="$errors->first('phone')">
                <input id="q-phone" type="tel" wire:model.lazy="phone" autocomplete="tel" placeholder="e.g. (555) 010-0199" class="cbz-input" {{ $invalid('phone') }}>
            </x-site.field>

            {{-- Box size: L × W × H with the unit switch --}}
            <div role="group" aria-labelledby="q-size-label" class="flex min-w-0 flex-col gap-2 sm:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-2">
                    <span id="q-size-label" class="text-label text-ink">Box size (inside)</span>
                    <div class="inline-flex gap-0.5 rounded-sm border border-line-input bg-paper p-0.5" role="radiogroup" aria-label="Unit">
                        @foreach (['inches' => 'in', 'cm' => 'cm', 'mm' => 'mm'] as $value => $label)
                            <label class="relative block">
                                <input type="radio" name="q-units" value="{{ $value }}" wire:model="units" class="peer absolute inset-0 size-full cursor-pointer opacity-0" aria-label="{{ $value }}">
                                <span class="block min-w-10 rounded-[7px] px-2.5 py-1 text-center font-mono text-[13px] leading-5 font-medium text-ink-muted peer-[:not(:checked):hover]:bg-paper-alt peer-checked:bg-navy peer-checked:text-ink-inverse peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-navy">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)_auto_minmax(0,1fr)] items-start gap-2">
                    @foreach ([['length', 'Length', 'Left to right'], ['width', 'Width', 'Front to back'], ['height', 'Height', 'Top to bottom']] as $i => [$field, $axis, $how])
                        @if ($i > 0)
                            <span class="pt-[18px] font-mono text-[16px] leading-11 text-ink-muted" aria-hidden="true">×</span>
                        @endif
                        <div class="flex min-w-0 flex-col gap-1">
                            <label for="q-{{ $field }}" class="font-mono text-[11px] leading-[14px] font-semibold tracking-[0.08em] text-ink uppercase">{{ $axis }}</label>
                            <input id="q-{{ $field }}" type="text" inputmode="decimal" wire:model.lazy="{{ $field }}" data-numeric
                                   class="cbz-input text-center font-mono font-medium tabular-nums" aria-describedby="q-{{ $field }}-how">
                            <span id="q-{{ $field }}-how" class="text-[12px] leading-4 text-ink-muted">{{ $how }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <x-site.field label="Quantity" for="q-quantity" required :error="$errors->first('quantity')">
                <input id="q-quantity" type="text" inputmode="numeric" wire:model.lazy="quantity" placeholder="e.g. 500"
                       class="cbz-input font-mono font-medium tabular-nums" {{ $invalid('quantity') }}>
            </x-site.field>

            <x-site.field label="Second quantity" for="q-quantity2" hint="Compare a larger run." :error="$errors->first('quantity2')">
                <input id="q-quantity2" type="text" inputmode="numeric" wire:model.lazy="quantity2" placeholder="e.g. 1000"
                       class="cbz-input font-mono font-medium tabular-nums" {{ $errors->has('quantity2') ? 'aria-invalid=true aria-describedby=q-quantity2-error' : 'aria-describedby=q-quantity2-hint' }}>
            </x-site.field>

            @if ($withArtwork)
            {{-- Artwork upload: the dashed teal border is the die-line fold line --}}
            <div class="flex min-w-0 flex-col gap-2 sm:col-span-2">
                <span class="text-label text-ink">Artwork</span>
                <label class="relative flex cursor-pointer flex-col items-center gap-2 rounded-md border-2 border-dashed border-teal bg-teal-tint/40 px-4 py-5 text-center transition-colors duration-150 hover:border-navy hover:bg-navy-tint focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-navy">
                    <input type="file" wire:model="art_design" multiple accept=".ai,.pdf,.psd,.cdr,.svg,.png,.jpg,.jpeg,.gif,.webp"
                           class="absolute inset-0 size-full cursor-pointer opacity-0" aria-describedby="q-art-types">
                    <span class="grid size-11 place-items-center rounded-full bg-paper text-teal-ink shadow-raise"><x-site.icon name="upload" :size="22" /></span>
                    <span class="text-[15px] leading-[22px] font-semibold text-ink">
                        <span wire:loading.remove wire:target="art_design">Drop your artwork here or <span class="text-navy underline underline-offset-[3px]">browse files</span></span>
                        <span wire:loading wire:target="art_design">Uploading…</span>
                    </span>
                    <span id="q-art-types" class="font-mono text-[12px] leading-[18px] text-ink-muted">AI, PDF, PSD, CDR, SVG, PNG, JPG, GIF, WEBP · up to 10 files</span>
                </label>

                @if ($errors->has('art_design'))
                    <p class="flex items-start gap-1 text-[13px] leading-[18px] font-medium text-danger"><x-site.icon name="circle-alert" :size="16" class="mt-px" />{{ $errors->first('art_design') }}</p>
                @endif

                @if (is_array($art_design) && count($art_design))
                    <ul class="flex flex-col gap-2">
                        @foreach ($art_design as $i => $file)
                            @php($fileError = $errors->first('art_design.' . $i))
                            <li class="grid grid-cols-[20px_minmax(0,1fr)_auto] items-center gap-3 rounded-sm bg-paper-alt py-2 pl-3 pr-2" wire:key="art-{{ $i }}">
                                <x-site.icon :name="$fileError ? 'circle-x' : 'circle-check'" class="{{ $fileError ? 'text-danger' : 'text-success' }}" />
                                <span class="min-w-0">
                                    <span class="block font-mono text-[13px] leading-5 font-medium break-all text-ink">{{ method_exists($file, 'getClientOriginalName') ? $file->getClientOriginalName() : 'File ' . ($i + 1) }}</span>
                                    <span class="block text-[12px] leading-4 {{ $fileError ? 'text-danger' : 'text-ink-muted' }}">
                                        {{ $fileError ?: (method_exists($file, 'getSize') ? number_format($file->getSize() / 1048576, 1) . ' MB · Uploaded' : 'Uploaded') }}
                                    </span>
                                </span>
                                <button type="button" wire:click="removeArtwork({{ $i }})" class="inline-grid size-9 cursor-pointer place-items-center rounded-full text-ink-muted hover:bg-paper hover:text-ink"
                                        aria-label="Remove {{ method_exists($file, 'getClientOriginalName') ? $file->getClientOriginalName() : 'file' }}">
                                    <x-site.icon name="x" />
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
            @endif

            <x-site.field label="Notes" for="q-notes" class="sm:col-span-2" :error="$errors->first('notes')">
                <textarea id="q-notes" rows="3" wire:model.lazy="notes" placeholder="e.g. Gold foil logo on the lid, matte lamination" class="cbz-input" {{ $invalid('notes') }}></textarea>
            </x-site.field>
        </div>

        <div class="flex flex-col gap-3">
            <x-site.button type="submit" size="lg" block wire:loading.attr="disabled" wire:target="saveQuote,art_design">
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
