@extends('site.layouts.app')

@section('content')
    @php
        $content = merchant_policy_content('contact_us', '
            <p>Questions about a custom packaging quote, artwork, production, shipping, or an existing order? Contact our support team and we will help you confirm the details before you place an order.</p>
            <p>Email: <a href="mailto:' . merchant_contact_email() . '">' . merchant_contact_email() . '</a></p>
            <p>Phone: <a href="tel:' . merchant_contact_phone() . '">' . merchant_contact_phone() . '</a></p>
            <p>Address: ' . sys_settings('address', 'East Meadow, NY 11554, USA') . '</p>
        ');
        [$pageTitle, $body] = \App\Support\EditorHtml::pullHeading($content, 'h1');
        $body = \App\Support\EditorHtml::tidy($body);

        $email = merchant_contact_email();
        $phone = merchant_contact_phone();
        $tel = preg_replace('/[^0-9+]/', '', $phone);
        $whatsapp = preg_replace('/[^0-9]/', '', (string) sys_settings('whatsapp'));
        $addresses = business_addresses();

        $methods = [
            ['phone', 'Call us', $phone, 'tel:' . $tel, 'Talk to a packaging specialist', 'bg-teal-tint text-teal-ink'],
            ['mail', 'Email us', $email, 'mailto:' . $email, 'Send sizes, artwork or questions', 'bg-orange-tint text-orange-ink'],
        ];
        if ($whatsapp) {
            $waLabel = strlen($whatsapp) === 11 && $whatsapp[0] === '1'
                ? '+1 (' . substr($whatsapp, 1, 3) . ') ' . substr($whatsapp, 4, 3) . '-' . substr($whatsapp, 7)
                : '+' . $whatsapp;
            $methods[] = ['message-circle', 'WhatsApp', $waLabel, 'https://wa.me/' . $whatsapp, 'Message us from your phone', 'bg-success-tint text-success'];
        }
    @endphp

    @include('site.partials.content-hero', [
        'crumbs' => [['Home', route('index')], ['Contact us', null]],
        'eyebrow' => 'Contact us',
        'icon' => 'mail',
        'title' => $pageTitle ?: 'Contact Us',
        'intro' => 'Quotes within 24 hours. Free design help and a 3D proof before anything is printed.',
    ])

    <section class="py-14 lg:py-20">
        <div class="mx-auto grid max-w-site gap-10 px-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,480px)] lg:gap-14 xl:gap-20">
            <div class="flex min-w-0 flex-col gap-8">
                @if (filled(\App\Support\EditorHtml::text($body)))
                    <div class="cbz-prose max-w-none text-body-lg text-ink-muted [&_strong]:text-ink">
                        {!! $body !!}
                    </div>
                @endif

                <ul class="grid gap-3 sm:grid-cols-2">
                    @foreach ($methods as [$icon, $label, $value, $href, $hint, $tone])
                        <li>
                            <a href="{{ $href }}" @if (str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif
                               class="group flex h-full flex-col gap-4 rounded-md bg-paper p-5 no-underline shadow-raise ring-1 ring-line transition hover:-translate-y-0.5 hover:shadow-card max-sm:flex-row">
                                <span class="grid size-12 shrink-0 place-items-center rounded-[12px] {{ $tone }}"><x-site.icon :name="$icon" :size="22" /></span>
                                <span class="min-w-0">
                                    <span class="block text-[13px] leading-5 font-semibold text-ink-muted">{{ $label }}</span>
                                    <span class="block text-[16px] leading-6 font-semibold [overflow-wrap:anywhere] text-ink group-hover:text-navy">{{ $value }}</span>
                                    <span class="mt-0.5 block text-[13px] leading-5 text-ink-muted">{{ $hint }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <button type="button" data-open-chat
                                class="group flex h-full w-full cursor-pointer flex-col gap-4 rounded-md bg-paper p-5 text-left shadow-raise ring-1 ring-line transition hover:-translate-y-0.5 hover:shadow-card max-sm:flex-row">
                            <span class="grid size-12 shrink-0 place-items-center rounded-[12px] bg-navy-tint text-navy"><x-site.icon name="message-circle" :size="22" /></span>
                            <span class="min-w-0">
                                <span class="block text-[13px] leading-5 font-semibold text-ink-muted">Live chat</span>
                                <span class="block text-[16px] leading-6 font-semibold text-ink group-hover:text-navy">Chat with us now</span>
                                <span class="mt-0.5 block text-[13px] leading-5 text-ink-muted">Quick answers while you browse</span>
                            </span>
                        </button>
                    </li>
                    @if (count($addresses))
                        <li class="sm:col-span-2">
                            <div class="flex h-full items-start gap-4 rounded-md bg-paper-alt p-5 ring-1 ring-line">
                                <span class="grid size-12 shrink-0 place-items-center rounded-[12px] bg-paper text-navy ring-1 ring-line"><x-site.icon name="map-pin" :size="22" /></span>
                                <div class="min-w-0">
                                    <p class="text-[13px] leading-5 font-semibold text-ink-muted">{{ count($addresses) === 1 ? 'Business address' : 'Business addresses' }}</p>
                                    @foreach ($addresses as $address)
                                        <p class="text-[16px] leading-6 font-semibold text-ink">{{ $address }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </li>
                    @endif
                </ul>
            </div>

            <div id="quote" class="scroll-mt-28 lg:sticky lg:top-28 lg:self-start">
                @livewire('get-quote-for-product-page', ['withArtwork' => false], key('contact-quote'))
            </div>
        </div>
    </section>

    @include('site.sections.faqs', ['faqs' => default_faqs()])
    @include('site.partials.merchant-transparency', ['withCards' => false])
@endsection
