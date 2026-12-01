{{--
    FAQ accordion beside a contact card.
    @include('site.sections.faqs', ['faqs' => [['question' => …, 'answer' => …], …], 'heading' => '…', 'intro' => '…'])
--}}
    {{-- ===================== FAQS ===================== --}}
@php
    $phone = trim((string) sys_settings('phone'));
    $tel = preg_replace('/[^0-9+]/', '', $phone);
    $email = trim((string) sys_settings('email'));
    $eyebrow = 'font-mono text-eyebrow uppercase';
    $faqs = array_values(array_filter($faqs ?? [], fn ($f) => filled($f['question'] ?? null) && filled($f['answer'] ?? null)));
@endphp
    @if (count($faqs))
        <section class="bg-paper-alt py-20 lg:py-24" aria-labelledby="faq-heading">
            <div class="mx-auto grid max-w-site gap-10 px-4 sm:px-6 lg:grid-cols-[minmax(0,380px)_minmax(0,1fr)] lg:gap-16">
                <div class="lg:sticky lg:top-28 lg:self-start">
                    <p class="{{ $eyebrow }} text-orange-ink">FAQs</p>
                    <h2 id="faq-heading" class="mt-3 text-display-lg text-ink">{{ $heading ?? 'Questions, answered' }}</h2>
                    <p class="mt-4 text-body-lg text-ink-muted">{{ $intro ?? 'The questions customers ask most about turnaround, printing, samples and proofs.' }}</p>

                    <div class="relative isolate mt-8 overflow-hidden rounded-lg bg-navy-deep p-6 text-white" data-surface="dark">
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
                        <x-site.button variant="light" size="sm" :href="route('faq')" class="mt-6">See all FAQs <x-site.icon name="arrow-right" :size="16" /></x-site.button>
                    </div>
                </div>

                <div class="flex min-w-0 flex-col gap-3">
                    @foreach ($faqs as $i => $faq)
                        <details class="group rounded-md bg-paper shadow-raise ring-1 ring-line transition open:ring-navy/30" @if ($i === 0) open @endif>
                            <summary class="flex cursor-pointer list-none items-start gap-4 p-5 sm:p-6 [&::-webkit-details-marker]:hidden">
                                <span class="mt-0.5 font-mono text-[13px] leading-6 font-semibold text-orange-ink tabular-nums">{{ sprintf('%02d', $i + 1) }}</span>
                                <span class="min-w-0 flex-1 text-[17px] leading-6 font-semibold text-ink group-hover:text-navy">{{ $faq['question'] }}</span>
                                <span class="grid size-8 shrink-0 place-items-center rounded-full bg-navy-tint text-navy transition duration-200 group-open:rotate-45 group-open:bg-navy group-open:text-white" aria-hidden="true">
                                    <x-site.icon name="plus" :size="16" :stroke="2.25" />
                                </span>
                            </summary>
                            <div class="-mt-1 px-5 pb-6 pl-[52px] text-body text-ink-muted sm:px-6 sm:pl-[60px]">{!! nl2br(e($faq['answer'])) !!}</div>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
