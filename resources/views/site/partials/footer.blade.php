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
    $colHead = 'mb-4 font-mono text-eyebrow uppercase text-navy';
    $colLink = 'text-body-sm text-ink no-underline hover:text-navy hover:underline';
@endphp
<footer class="bg-paper-alt text-ink">
    <div class="mx-auto grid max-w-site gap-10 px-4 pb-12 pt-16 sm:grid-cols-2 sm:px-6 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)_minmax(0,0.8fr)_minmax(0,0.8fr)_minmax(0,1.1fr)] lg:gap-8">

        {{-- Brand --}}
        <div class="flex flex-col gap-4 sm:col-span-2 lg:col-span-1">
            <a href="{{ route('index') }}" class="block w-[176px]" title="{{ config('app.name') }} home">
                <img src="https://res.cloudinary.com/dhxnzgb0d/image/upload/v1749666522/logo_iiokuk.svg" alt="{{ config('app.name') }}" width="176" height="65" class="h-auto w-full" loading="lazy">
            </a>
            @if (filled(sys_settings('about_company')))
                <p class="max-w-[42ch] text-body-sm text-ink-muted">{{ sys_settings('about_company') }}</p>
            @endif
            @if ($socials)
                <div class="flex flex-wrap items-center gap-2" aria-label="Follow us">
                    @foreach ($socials as $network => $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="Follow us on {{ $network }}" title="Follow us on {{ $network }}"
                           class="inline-grid size-10 place-items-center rounded-sm border border-line bg-paper hover:border-navy">
                            @if ($social['icon'])
                                <img src="{{ asset('assets/imgs/theme/icons/' . $social['icon']) }}" alt="" width="18" height="18" loading="lazy">
                            @else
                                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="#0A66C2" d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.36V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Contact --}}
        <div>
            <h2 class="{{ $colHead }}">Contact us</h2>
            <ul class="flex flex-col gap-3 text-body-sm">
                @foreach ($addresses as $address)
                    <li class="flex items-start gap-2">
                        <x-site.icon name="map-pin" :size="18" class="mt-0.5 text-navy" />
                        <a href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($address) }}" target="_blank" rel="noopener" class="text-ink no-underline hover:underline">{{ $address }}</a>
                    </li>
                @endforeach
                @if ($phone)
                    <li class="flex items-start gap-2">
                        <x-site.icon name="phone" :size="18" class="mt-0.5 text-navy" />
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="text-ink no-underline hover:underline">{{ $phone }}</a>
                    </li>
                @endif
                @if ($email)
                    <li class="flex items-start gap-2">
                        <x-site.icon name="mail" :size="18" class="mt-0.5 text-navy" />
                        <a href="mailto:{{ $email }}" class="break-all text-ink no-underline hover:underline">{{ $email }}</a>
                    </li>
                @endif
            </ul>
        </div>

        {{-- Link columns --}}
        @foreach ($links as $heading => $items)
            <nav aria-label="{{ $heading }}">
                <h2 class="{{ $colHead }}">{{ $heading }}</h2>
                <ul class="flex flex-col gap-2">
                    @foreach ($items as [$label, $url])
                        <li><a href="{{ $url }}" class="{{ $colLink }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach

        {{-- Map and payments --}}
        <div class="flex flex-col gap-4">
            <h2 class="{{ $colHead }} mb-0">Find us</h2>
            <div class="aspect-[4/3] max-w-full overflow-hidden rounded-md border border-line bg-paper">
                <iframe title="{{ config('app.name') }} location map" class="size-full border-0"
                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d49609340.39256505!2d-73.966337!3d40.631782!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c2458f5f0f88df%3A0xa323ea2a45d756d6!2sCustom%20Boxes%20Zone%20-%20Custom%20Packaging%20Wholesale!5e0!3m2!1sen!2sus!4v1744664946140!5m2!1sen!2sus"
                        allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <p class="inline-flex items-center gap-2 text-body-sm text-ink-muted"><x-site.icon name="shield-check" :size="18" class="text-teal-ink" />Secured payment gateways</p>
            <img src="{{ asset('assets/imgs/theme/payment-method.png') }}" alt="Accepted payment methods" class="h-auto max-w-[220px]" loading="lazy">
        </div>
    </div>

    <div class="bg-navy-deep" data-surface="dark">
        <div class="mx-auto flex min-h-13 max-w-site flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 py-3 text-[13px] leading-[18px] text-ink-inverse-muted sm:px-6">
            <p class="[&_a]:text-ink-inverse [&_strong]:font-semibold">&copy; {{ date('Y') }}, {!! sys_settings('footer_content') !!}</p>
            <nav aria-label="Legal" class="flex gap-5">
                <a href="{{ route('SecurityAndPrivacy') }}" class="text-ink-inverse no-underline hover:underline">Privacy</a>
                <a href="{{ route('termsAndCondition') }}" class="text-ink-inverse no-underline hover:underline">Terms</a>
                <a href="{{ route('shippingPolicy') }}" class="text-ink-inverse no-underline hover:underline">Shipping</a>
            </nav>
        </div>
    </div>
</footer>
