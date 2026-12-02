@extends('site.layouts.app')

@section('content')
    @php
        $confirmation = session('confirmation', []);
        $heading = $confirmation['heading'] ?? 'Thank you for getting in touch';
        $message = $confirmation['message'] ?? session('message') ?? 'We have received your request. One of our packaging specialists will be in touch shortly.';
        $reference = $confirmation['reference'] ?? null;
        $phone = trim((string) sys_settings('phone'));
        $tel = preg_replace('/[^0-9+]/', '', $phone);
        $email = trim((string) sys_settings('email'));
        $steps = [
            ['circle-check', 'We review your specification', 'Our team checks your sizes, quantities and artwork.'],
            ['mail', 'You receive a quote', 'A full breakdown lands in your inbox within 24 hours.'],
            ['truck', 'We produce and ship', "Approve the proof and we'll start production right away."],
        ];
    @endphp

    <section class="relative isolate overflow-hidden bg-paper-alt py-14 lg:py-24">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -left-40 -top-48 size-[520px] rounded-full bg-success-tint blur-3xl"></div>
            <div class="absolute -bottom-56 -right-40 size-[480px] rounded-full bg-orange-tint blur-3xl"></div>
            <div class="absolute inset-0 [mask-image:radial-gradient(ellipse_60%_70%_at_50%_0%,black_10%,transparent_70%)]">
                <div class="cbz-dieline-art absolute inset-0 bg-teal opacity-20"></div>
            </div>
        </div>

        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <div class="rounded-xl bg-paper p-6 text-center shadow-lift ring-1 ring-line sm:p-10 lg:p-12">
                <span class="mx-auto grid size-16 place-items-center rounded-full bg-success-tint text-success ring-8 ring-success-tint/50" aria-hidden="true">
                    <x-site.icon name="check" :size="32" :stroke="2.5" />
                </span>
                <h1 class="mt-6 text-display-lg text-ink">{{ $heading }}</h1>
                <p class="mx-auto mt-3 max-w-[52ch] text-body-lg text-ink-muted">{{ $message }}</p>

                @if ($reference)
                    <div class="mx-auto mt-7 inline-flex flex-col items-center gap-1 rounded-md border border-dashed border-line-input bg-paper-alt px-6 py-4">
                        <span class="font-mono text-eyebrow text-ink-muted uppercase">Your reference</span>
                        <strong class="font-mono text-[24px] leading-8 font-semibold tracking-wide text-ink">{{ $reference }}</strong>
                        <span class="text-[13px] leading-5 text-ink-muted">Quote this number when you contact us.</span>
                    </div>
                @endif

                <ol class="mt-10 grid gap-3 text-left sm:grid-cols-3" aria-label="What happens next">
                    @foreach ($steps as $i => [$icon, $title, $text])
                        <li class="flex gap-3 rounded-md bg-paper-alt p-4 ring-1 ring-line sm:flex-col">
                            <span class="grid size-10 shrink-0 place-items-center rounded-full bg-navy font-mono text-[14px] font-semibold text-white">{{ $i + 1 }}</span>
                            <span class="min-w-0">
                                <span class="block text-[15px] leading-5 font-semibold text-ink">{{ $title }}</span>
                                <span class="mt-1 block text-[13px] leading-5 text-ink-muted">{{ $text }}</span>
                            </span>
                        </li>
                    @endforeach
                </ol>

                <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
                    <x-site.button :href="route('allproducts')"><x-site.icon name="package" :size="18" />Continue Shopping</x-site.button>
                    <x-site.button variant="outline" :href="route('index')">Back to Home</x-site.button>
                </div>

                @if ($phone || $email)
                    <p class="mt-8 border-t border-line pt-6 text-body-sm text-ink-muted">
                        Need it sooner?
                        @if ($phone)
                            Call <a href="tel:{{ $tel }}" class="font-semibold text-navy underline">{{ $phone }}</a>
                        @endif
                        @if ($phone && $email) or @endif
                        @if ($email)
                            email <a href="mailto:{{ $email }}" class="font-semibold break-all text-navy underline">{{ $email }}</a>
                        @endif
                    </p>
                @endif
            </div>
        </div>
    </section>

    @include('site.sections.brands')
@endsection
