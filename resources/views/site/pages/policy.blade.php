{{-- One template for the four policy pages. PagesController passes $policy: privacy | refund | shipping | terms. --}}
@extends('site.layouts.app')

@section('content')
    @php
        $policies = [
            'privacy' => [
                'title' => 'Privacy Policy',
                'nav' => 'Privacy policy',
                'route' => 'SecurityAndPrivacy',
                'match' => 'privacy',
                'intro' => 'How we collect, use and protect the information you share with us.',
                'html' => fn () => merchant_policy_content('privacy_policy'),
            ],
            'refund' => [
                'title' => 'Refund Policy',
                'nav' => 'Refund policy',
                'route' => 'refundPolicy',
                'match' => 'refund',
                'intro' => 'When custom orders can be changed, cancelled, replaced or refunded.',
                'html' => fn () => merchant_policy_content('refund_policy', '
                    <p>Because custom packaging is manufactured to each customer\'s approved specifications, refund and return eligibility depends on the order status and the nature of the issue.</p>
                    <h2>Before Production</h2>
                    <p>If production has not started, contact us immediately and we will review whether the order can be changed or cancelled.</p>
                    <h2>After Production</h2>
                    <p>Custom printed or custom sized packaging cannot usually be returned for a preference change after production has started or the order has shipped.</p>
                    <h2>Damaged, Defective, or Incorrect Orders</h2>
                    <p>If your order arrives damaged, defective, or materially different from the approved proof, contact us within 3 business days with your order details and photos. We will review the issue and may offer a replacement, remake, credit, or refund depending on the circumstances.</p>
                    <h2>How To Contact Us</h2>
                    <p>Email ' . merchant_contact_email() . ' or call ' . merchant_contact_phone() . ' for refund or return help.</p>
                '),
            ],
            'shipping' => [
                'title' => 'Shipping Policy',
                'nav' => 'Shipping policy',
                'route' => 'shippingPolicy',
                'match' => 'shipping policy',
                'intro' => 'Production and delivery timelines, shipping costs, tracking and what to do if a shipment arrives damaged.',
                'html' => fn () => merchant_policy_content('shipping_policy', '
                    <p>We ship custom packaging orders across the United States. Because every order is custom manufactured, shipping details are confirmed with the written quote before payment is collected.</p>
                    <h2>Production and Handling Time</h2>
                    <p>Most standard custom box orders move into production after artwork approval and payment confirmation. Estimated production time is usually 7 to 10 business days unless a different timeline is stated in your written quote.</p>
                    <h2>Delivery Time</h2>
                    <p>Transit time depends on destination, order size, carrier availability, and freight requirements. We share estimated delivery timing before the order is finalized.</p>
                    <h2>Shipping Cost</h2>
                    <p>Shipping may be free, included, or separately quoted depending on box type, quantity, package weight, and delivery location. Any shipping cost is disclosed before payment.</p>
                    <h2>Order Tracking</h2>
                    <p>When tracking is available, we provide tracking details after the order ships.</p>
                    <h2>Damaged or Missing Shipments</h2>
                    <p>Please contact us as soon as possible at ' . merchant_contact_email() . ' or ' . merchant_contact_phone() . ' if your shipment arrives damaged, incomplete, or delayed. Keep packaging and photos so we can help investigate with the carrier.</p>
                '),
            ],
            'terms' => [
                'title' => 'Terms of Services',
                'nav' => 'Terms of services',
                'route' => 'termsAndCondition',
                'match' => 'terms',
                'intro' => 'The terms that apply when you use our website and order custom packaging from us.',
                'html' => fn () => merchant_policy_content('terms_and_condition'),
            ],
        ];
        $current = $policies[$policy] ?? $policies['privacy'];

        $html = \App\Support\EditorHtml::tidy(($current['html'])());
        // Drop an opening heading that only repeats the page title ("Privacy policy:", "Refund Policy Custom Boxes Zone").
        [$first, $rest] = \App\Support\EditorHtml::pullHeading($html, 'h2', true);
        if ($first && str_contains(strtolower($first), $current['match'])) {
            $html = $rest;
        }
        [$html, $toc] = \App\Support\EditorHtml::withHeadingIds($html, 'h2');
    @endphp

    @include('site.partials.content-hero', [
        'crumbs' => [['Home', route('index')], [$current['title'], null]],
        'eyebrow' => 'Policies',
        'icon' => 'file-text',
        'title' => $current['title'],
        'intro' => $current['intro'],
    ])

    <section class="py-12 lg:py-20">
        <div class="mx-auto grid max-w-site gap-10 px-4 sm:px-6 lg:grid-cols-[minmax(0,260px)_minmax(0,1fr)] lg:gap-16">
            <aside class="flex min-w-0 flex-col gap-8 lg:sticky lg:top-28 lg:self-start">
                <nav aria-label="Policies">
                    <p class="font-mono text-eyebrow text-ink-muted uppercase max-lg:sr-only">Policies</p>
                    <ul class="scrollbar-none -mx-4 flex gap-2 overflow-x-auto px-4 lg:mx-0 lg:mt-3 lg:flex-col lg:gap-1 lg:overflow-visible lg:px-0">
                        @foreach ($policies as $key => $item)
                            @php
                                $active = $key === $policy;
                            @endphp
                            <li class="shrink-0">
                                <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif
                                   class="flex items-center gap-2 rounded-full px-4 py-2 text-[14px] leading-5 font-semibold no-underline ring-1 transition lg:rounded-sm lg:px-3 lg:ring-0 {{ $active ? 'bg-navy text-white ring-navy lg:bg-navy-tint lg:text-navy' : 'bg-paper text-ink-muted ring-line hover:text-ink lg:bg-transparent lg:hover:bg-paper-alt' }}">
                                    {{ $item['nav'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                @if (count($toc) > 1)
                    <nav aria-label="On this page" class="max-lg:hidden">
                        <p class="font-mono text-eyebrow text-ink-muted uppercase">On this page</p>
                        <ol class="mt-3 flex flex-col border-l-2 border-line">
                            @foreach ($toc as $item)
                                <li>
                                    <button type="button" data-scroll-to="{{ $item['id'] }}" class="-ml-0.5 block w-full cursor-pointer border-l-2 border-transparent py-1.5 pl-4 text-left text-[14px] leading-5 text-ink-muted no-underline hover:border-navy hover:text-navy">{{ $item['label'] }}</button>
                                </li>
                            @endforeach
                        </ol>
                    </nav>
                @endif
            </aside>

            <article class="cbz-prose min-w-0 max-w-[72ch] text-ink-muted [&_h2]:scroll-mt-28 [&_strong]:text-ink">
                {!! $html !!}
            </article>
        </div>
    </section>

    @include('site.partials.merchant-transparency')
@endsection
