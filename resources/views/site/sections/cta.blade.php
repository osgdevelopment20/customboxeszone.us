{{-- Closing call to action (orange band). Links to #quote, so use it on pages that render the quote form,
     or pass 'quoteHref' (e.g. route('get.quotes')) on pages without one. --}}
@php
    $phone = trim((string) sys_settings('phone'));
    $tel = preg_replace('/[^0-9+]/', '', $phone);
    $email = trim((string) sys_settings('email'));
@endphp
    {{-- ===================== CALL TO ACTION ===================== --}}
    <section class="relative isolate overflow-hidden bg-orange">
        <div aria-hidden="true" class="cbz-dieline-art absolute inset-0 -z-10 bg-navy-deep opacity-[0.14]"></div>
        <div class="mx-auto flex max-w-site flex-col gap-8 px-4 py-16 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:py-20">
            <div class="max-w-2xl">
                <h2 class="text-display-lg text-navy-deep">Ready to see your box?</h2>
                <p class="mt-3 text-body-lg text-navy-deep">Send your size and quantity. We'll reply with pricing and a free 3D proof, no obligation.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <x-site.button variant="secondary" size="lg" :href="$quoteHref ?? '#quote'" class="bg-navy-deep hover:bg-navy">Get my free quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                @if ($phone)
                    <x-site.button variant="outline" size="lg" :href="'tel:' . $tel" class="border-navy-deep bg-transparent text-navy-deep hover:bg-white/25"><x-site.icon name="phone" :size="18" />{{ $phone }}</x-site.button>
                @endif
            </div>
        </div>
    </section>
