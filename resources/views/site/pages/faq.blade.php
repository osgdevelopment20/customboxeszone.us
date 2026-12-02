@extends('site.layouts.app')

@section('content')
    @php
        $raw = (string) sys_settings('faqs');
        $faqs = \App\Support\EditorHtml::faqPairs($raw);
        $phone = trim((string) sys_settings('phone'));
        $tel = preg_replace('/[^0-9+]/', '', $phone);
        $email = trim((string) sys_settings('email'));
    @endphp

    @include('site.partials.content-hero', [
        'crumbs' => [['Home', route('index')], ['Frequently asked questions', null]],
        'eyebrow' => 'Help center',
        'icon' => 'help-circle',
        'title' => 'Frequently Asked Questions',
        'intro' => 'Answers about minimums, turnaround, printing, proofs, samples and shipping.',
    ])

    <section class="py-14 lg:py-20">
        <div class="mx-auto grid max-w-site gap-10 px-4 sm:px-6 lg:grid-cols-[minmax(0,340px)_minmax(0,1fr)] lg:gap-16">
            <aside class="flex flex-col gap-5 lg:sticky lg:top-28 lg:self-start">
                @if (count($faqs))
                    <div>
                        <label for="faq-filter" class="text-[14px] leading-5 font-semibold text-ink">Search the questions</label>
                        <div class="relative mt-2">
                            <x-site.icon name="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted" />
                            <input id="faq-filter" type="search" autocomplete="off" placeholder="e.g. samples, shipping" class="cbz-input pl-10" data-faq-filter aria-controls="faq-list">
                        </div>
                        <p class="mt-2 text-[13px] leading-5 text-ink-muted" aria-live="polite" data-faq-count>{{ count($faqs) }} questions</p>
                    </div>
                @endif

                <div class="relative isolate overflow-hidden rounded-lg bg-navy-deep p-6 text-white" data-surface="dark">
                    <div aria-hidden="true" class="pointer-events-none absolute -right-16 -top-16 -z-10 size-48 rounded-full bg-navy opacity-80 blur-2xl"></div>
                    <p class="font-display text-[20px] leading-6 font-semibold text-white">Still have a question?</p>
                    <p class="mt-1.5 text-body-sm text-ink-inverse-muted">Talk to a packaging specialist. We're happy to help you pick a style, stock and finish.</p>
                    <div class="mt-5 flex flex-col gap-2.5">
                        @if ($phone)
                            <a href="tel:{{ $tel }}" class="inline-flex items-center gap-3 text-[15px] leading-5 font-semibold text-white no-underline hover:underline">
                                <span class="grid size-9 place-items-center rounded-full bg-white/10"><x-site.icon name="phone" :size="16" /></span>{{ $phone }}
                            </a>
                        @endif
                        @if ($email)
                            <a href="mailto:{{ $email }}" class="inline-flex items-center gap-3 text-[15px] leading-5 font-semibold break-all text-white no-underline hover:underline">
                                <span class="grid size-9 shrink-0 place-items-center rounded-full bg-white/10"><x-site.icon name="mail" :size="16" /></span>{{ $email }}
                            </a>
                        @endif
                    </div>
                    <x-site.button variant="light" size="sm" :href="route('contactUs')" class="mt-6">Contact us <x-site.icon name="arrow-right" :size="16" /></x-site.button>
                </div>
            </aside>

            <div class="min-w-0">
                @if (count($faqs))
                    <div id="faq-list" class="flex flex-col gap-3">
                        @foreach ($faqs as $i => $faq)
                            <details class="group rounded-md bg-paper shadow-raise ring-1 ring-line transition open:ring-navy/30" data-faq-item @if ($i === 0) open @endif>
                                <summary class="flex cursor-pointer list-none items-start gap-4 p-5 sm:p-6 [&::-webkit-details-marker]:hidden">
                                    <span class="mt-0.5 font-mono text-[13px] leading-6 font-semibold text-orange-ink tabular-nums">{{ sprintf('%02d', $i + 1) }}</span>
                                    <h2 class="min-w-0 flex-1 font-sans text-[17px] leading-6 font-semibold text-ink group-hover:text-navy">{{ $faq['question'] }}</h2>
                                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-navy-tint text-navy transition duration-200 group-open:rotate-45 group-open:bg-navy group-open:text-white" aria-hidden="true">
                                        <x-site.icon name="plus" :size="16" :stroke="2.25" />
                                    </span>
                                </summary>
                                <div class="cbz-prose -mt-1 max-w-none px-5 pb-6 pl-[52px] text-ink-muted sm:px-6 sm:pl-[60px] [&_strong]:text-ink">
                                    {!! $faq['answer'] !!}
                                </div>
                            </details>
                        @endforeach
                    </div>
                    <div hidden data-faq-empty class="rounded-md bg-paper-alt p-8 text-center ring-1 ring-line">
                        <p class="font-display text-[20px] leading-6 font-semibold text-ink">No questions match that search</p>
                        <p class="mt-2 text-body text-ink-muted">Try another word, or <a href="{{ route('contactUs') }}" class="font-medium text-navy underline">ask us directly</a>.</p>
                    </div>
                @else
                    <div class="cbz-prose max-w-none">{!! \App\Support\EditorHtml::tidy($raw) !!}</div>
                @endif
            </div>
        </div>
    </section>

    @include('site.sections.cta', ['quoteHref' => route('get.quotes')])
@endsection
