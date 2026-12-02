@extends('site.layouts.app')

@section('content')
    @php
        [$pageTitle, $body] = \App\Support\EditorHtml::pullHeading(merchant_policy_content('about_us'), 'h1');
        $body = \App\Support\EditorHtml::tidy($body);
        $eyebrow = 'font-mono text-eyebrow uppercase';
        $stats = [
            ['500,000+', 'boxes printed every month'],
            ['100', 'boxes minimum order'],
            ['8–12', 'business days standard turnaround'],
            ['3', 'production hubs: USA, UK and Middle East'],
        ];
        $features = [
            ['palette', 'Free design support', 'bg-orange-tint text-orange-ink'],
            ['package', '3D proof before printing', 'bg-teal-tint text-teal-ink'],
            ['layers', 'Low minimum, 100 boxes', 'bg-navy-tint text-navy'],
            ['clock', '8–12 business days, rush 4–6', 'bg-orange-tint text-orange-ink'],
            ['ruler', 'Any size, any style', 'bg-teal-tint text-teal-ink'],
            ['tag', 'Die cutting, gluing & shipping included', 'bg-navy-tint text-navy'],
        ];
    @endphp

    @include('site.partials.content-hero', [
        'crumbs' => [['Home', route('index')], ['About us', null]],
        'eyebrow' => 'About us',
        'icon' => 'package',
        'title' => $pageTitle ?: 'About Us',
        'intro' => 'Custom printed packaging, made to your size and shipped flat to businesses across the United States.',
    ])

    {{-- Stats --}}
    <section class="bg-navy-deep text-white" data-surface="dark" aria-label="Custom Boxes Zone in numbers">
        <dl class="mx-auto grid max-w-site grid-cols-2 gap-px bg-white/10 lg:grid-cols-4">
            @foreach ($stats as [$value, $label])
                <div class="flex flex-col gap-1 bg-navy-deep px-4 py-7 sm:px-6 lg:py-9">
                    <dt class="order-2 text-[14px] leading-5 text-ink-inverse-muted">{{ $label }}</dt>
                    <dd class="order-1 font-display text-[34px] leading-10 font-bold tracking-[-0.01em] text-white lg:text-[44px] lg:leading-[48px]">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- Story --}}
    <section class="py-16 lg:py-24">
        <div class="mx-auto grid max-w-site gap-12 px-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,360px)] lg:gap-16">
            <article class="cbz-prose min-w-0 max-w-[74ch] text-ink-muted [&_h2]:text-display-md [&_h2]:text-ink [&_h3]:text-ink [&_strong]:text-ink">
                {!! $body !!}
            </article>

            <aside class="flex flex-col gap-5 lg:sticky lg:top-28 lg:self-start">
                <div class="rounded-lg bg-paper p-6 shadow-card ring-1 ring-line">
                    <p class="{{ $eyebrow }} text-orange-ink">Every order includes</p>
                    <ul class="mt-4 flex flex-col gap-3">
                        @foreach ($features as [$icon, $label, $tone])
                            <li class="flex items-center gap-3 text-[15px] leading-5 font-medium text-ink">
                                <span class="grid size-9 shrink-0 place-items-center rounded-[10px] {{ $tone }}"><x-site.icon :name="$icon" :size="18" /></span>{{ $label }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="relative isolate overflow-hidden rounded-lg bg-orange p-6">
                    <div aria-hidden="true" class="cbz-dieline-art absolute inset-0 -z-10 bg-navy-deep opacity-[0.14]"></div>
                    <p class="font-display text-[22px] leading-7 font-semibold text-navy-deep">Have a box in mind?</p>
                    <p class="mt-1.5 text-body-sm text-navy-deep">Send your size and quantity for pricing and a free 3D proof.</p>
                    <x-site.button variant="secondary" :href="route('get.quotes')" class="mt-5 bg-navy-deep hover:bg-navy" block>Get a free quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                </div>
            </aside>
        </div>
    </section>

    <div class="bg-paper-alt">
        @include('site.sections.steps', ['quoteHref' => route('get.quotes')])
    </div>
    @include('site.sections.brands')
    @include('site.partials.merchant-transparency')
    @include('site.sections.cta', ['quoteHref' => route('get.quotes')])
@endsection
