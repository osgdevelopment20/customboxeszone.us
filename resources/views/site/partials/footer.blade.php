@php
    $addresses = business_addresses();
    $phone = trim((string) sys_settings('phone'));
    $email = trim((string) sys_settings('email'));
    $socials = array_filter([
        'Facebook'  => ['url' => sys_settings('facebook'), 'icon' => 'icon-facebook.svg'],
        'X'         => ['url' => sys_settings('x'), 'icon' => 'icon-twitter.svg'],
        'Instagram' => ['url' => sys_settings('instagram'), 'icon' => 'icon-instagram.svg'],
        'Pinterest' => ['url' => sys_settings('pinterest'), 'icon' => 'icon-pinterest.svg'],
        'YouTube'   => ['url' => sys_settings('youtube'), 'icon' => 'icon-youtube.svg'],
        'LinkedIn'  => ['url' => sys_settings('linkedin'), 'icon' => null],
    ], fn ($social) => filled($social['url']));
    $links = [
        'Company' => [
            ['About us', route('aboutUs')],
            ['Contact us', route('contactUs')],
            ['Blog', route('blog.page')],
            ['FAQs', route('faq')],
            ['All products', route('allproducts')],
        ],
        'Policies' => [
            ['Privacy policy', route('SecurityAndPrivacy')],
            ['Refund policy', route('refundPolicy')],
            ['Return policy', route('returnPolicy')],
            ['Shipping policy', route('shippingPolicy')],
            ['Terms & conditions', route('termsAndCondition')],
        ],
    ];
    $colHead = 'mb-5 font-mono text-eyebrow uppercase text-orange';
    $colLink = 'text-body-sm text-ink-inverse-muted no-underline transition-colors hover:text-white';
@endphp
<footer class="relative isolate overflow-hidden bg-navy-deep text-ink-inverse-muted" data-surface="dark">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
        <div class="absolute -left-40 -top-56 size-[560px] rounded-full bg-navy opacity-60 blur-3xl"></div>
        <div class="absolute -bottom-40 right-[-8%] size-[420px] rounded-full bg-teal opacity-20 blur-3xl"></div>
    </div>

    <div class="mx-auto grid max-w-site gap-12 px-4 pb-12 pt-16 sm:grid-cols-2 sm:px-6 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,1.3fr)_minmax(0,0.7fr)_minmax(0,0.75fr)_minmax(0,1fr)] lg:gap-10 lg:pt-20">

        {{-- Brand: the full-color logo sits on a white label, like a box sticker --}}
        <div class="flex flex-col gap-5 sm:col-span-2 lg:col-span-1">
            <a href="{{ route('index') }}" class="inline-block self-start rounded-md bg-white px-4 py-3 shadow-raise" title="{{ config('app.name') }} home">
                <img src="https://res.cloudinary.com/dhxnzgb0d/image/upload/v1749666522/logo_iiokuk.svg" alt="{{ config('app.name') }}" width="168" height="62" class="h-auto w-[168px]" loading="lazy">
            </a>
            @if (filled(sys_settings('about_company')))
                <p class="max-w-[44ch] text-body-sm">{{ sys_settings('about_company') }}</p>
            @endif
            @if ($socials)
                <div class="flex flex-wrap items-center gap-2" aria-label="Follow us">
                    @foreach ($socials as $network => $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="Follow us on {{ $network }}" title="Follow us on {{ $network }}"
                           class="inline-grid size-10 place-items-center rounded-full bg-white transition-transform duration-200 hover:-translate-y-0.5">
                            @if ($social['icon'])
                                <img src="{{ asset('assets/imgs/theme/icons/' . $social['icon']) }}" alt="" width="17" height="17" loading="lazy">
                            @else
                                <svg viewBox="0 0 24 24" width="17" height="17" aria-hidden="true"><path fill="#0A66C2" d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.36V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Contact --}}
        <div>
            <h2 class="{{ $colHead }}">Contact us</h2>
            <ul class="flex flex-col gap-4 text-body-sm">
                @foreach ($addresses as $address)
                    <li class="flex items-start gap-3">
                        <span class="grid size-8 shrink-0 place-items-center rounded-full bg-white/10 text-white"><x-site.icon name="map-pin" :size="16" /></span>
                        <a href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($address) }}" target="_blank" rel="noopener" class="pt-1 text-ink-inverse-muted no-underline hover:text-white">{{ $address }}</a>
                    </li>
                @endforeach
                @if ($phone)
                    <li class="flex items-center gap-3">
                        <span class="grid size-8 shrink-0 place-items-center rounded-full bg-white/10 text-white"><x-site.icon name="phone" :size="16" /></span>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="font-semibold text-white no-underline hover:underline">{{ $phone }}</a>
                    </li>
                @endif
                @if ($email)
                    <li class="flex items-center gap-3">
                        <span class="grid size-8 shrink-0 place-items-center rounded-full bg-white/10 text-white"><x-site.icon name="mail" :size="16" /></span>
                        <a href="mailto:{{ $email }}" class="min-w-0 break-words text-white no-underline hover:underline">{{ \Illuminate\Support\Str::before($email, '@') }}@<wbr>{{ \Illuminate\Support\Str::after($email, '@') }}</a>
                    </li>
                @endif
            </ul>
        </div>

        {{-- Link columns --}}
        @foreach ($links as $heading => $items)
            <nav aria-label="{{ $heading }}">
                <h2 class="{{ $colHead }}">{{ $heading }}</h2>
                <ul class="flex flex-col gap-3">
                    @foreach ($items as [$label, $url])
                        <li><a href="{{ $url }}" class="{{ $colLink }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach

        {{-- Map and payments --}}
        <div class="flex flex-col gap-4">
            <h2 class="{{ $colHead }} mb-1">Find us</h2>
            <div class="aspect-[4/3] max-w-full overflow-hidden rounded-md ring-1 ring-white/15">
                {{-- src is set after page load (site.js initDeferredImages): the embed pulls ~600 KB of Maps JS. --}}
                <iframe title="{{ config('app.name') }} location map" class="size-full border-0"
                        data-defer-src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d49609340.39256505!2d-73.966337!3d40.631782!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c2458f5f0f88df%3A0xa323ea2a45d756d6!2sCustom%20Boxes%20Zone%20-%20Custom%20Packaging%20Wholesale!5e0!3m2!1sen!2sus!4v1744664946140!5m2!1sen!2sus"
                        allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <p class="inline-flex items-center gap-2 text-body-sm"><x-site.icon name="shield-check" :size="18" class="text-teal" />Secured payment gateways</p>
            <span class="inline-block max-w-full self-start rounded-sm bg-white px-3 py-2">
                <img src="{{ asset('assets/imgs/theme/payment-method.png') }}" alt="Accepted payment methods" class="block h-auto w-[200px] max-w-full" loading="lazy">
            </span>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto flex min-h-14 max-w-site flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 py-4 text-[13px] leading-[18px] sm:px-6">
            <p class="[&_a]:text-white [&_strong]:font-semibold [&_strong]:text-white">&copy; {{ date('Y') }}, {!! sys_settings('footer_content') !!}</p>
            <nav aria-label="Legal" class="flex gap-5">
                <a href="{{ route('SecurityAndPrivacy') }}" class="text-ink-inverse-muted no-underline hover:text-white">Privacy</a>
                <a href="{{ route('termsAndCondition') }}" class="text-ink-inverse-muted no-underline hover:text-white">Terms</a>
                <a href="{{ route('shippingPolicy') }}" class="text-ink-inverse-muted no-underline hover:text-white">Shipping</a>
            </nav>
        </div>
    </div>
</footer>
