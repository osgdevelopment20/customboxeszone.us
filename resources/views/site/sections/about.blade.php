{{--
    Long-form description beside a sticky heading, folded behind "Read more".
    @include('site.sections.about', ['label' => '…', 'heading' => '…', 'intro' => '…', 'html' => $richHtml])
--}}
    {{-- ===================== ABOUT (homepage description from settings) ===================== --}}
    @php
        $eyebrow = 'font-mono text-eyebrow uppercase';
        $html = clean_editor_html($html ?? '');
        $facts = $facts ?? [['100', 'boxes minimum'], ['500k+', 'boxes a month'], ['8–12', 'day turnaround'], ['Free', 'design & 3D proof']];
    @endphp
    @if (filled(strip_tags($html)))
        <section class="py-20 lg:py-24" aria-labelledby="about-heading">
            <div class="mx-auto grid max-w-site gap-10 px-4 sm:px-6 lg:grid-cols-[minmax(0,380px)_minmax(0,1fr)] lg:gap-16">
                <div class="lg:sticky lg:top-28 lg:self-start">
                    <p class="{{ $eyebrow }} text-orange-ink">{{ $label ?? 'About Custom Boxes Zone' }}</p>
                    <h2 id="about-heading" class="mt-3 text-display-lg text-ink">{{ $heading }}</h2>
                    @if (filled($intro ?? null))
                        <p class="mt-4 text-body-lg text-ink-muted">{{ $intro }}</p>
                    @endif
                    <dl class="mt-8 grid grid-cols-2 gap-3">
                        @foreach ($facts as [$value, $factLabel])
                            <div class="rounded-md bg-paper-alt p-4">
                                <dt class="sr-only">{{ $factLabel }}</dt>
                                <dd class="font-display text-[26px] leading-none font-bold text-navy">{{ $value }}</dd>
                                <dd class="mt-1.5 text-[13px] leading-[18px] text-ink-muted">{{ $factLabel }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <x-site.button href="#quote" class="mt-8">Get a free quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                </div>

                <div class="min-w-0" data-expand>
                    <div id="about-body" data-expand-body
                         class="cbz-prose text-ink-muted [&_h2]:text-ink [&_h3]:text-ink [&_strong]:text-ink [&>p:first-child]:text-body-lg [&>p:first-child]:text-ink data-[collapsed=true]:max-h-[560px] data-[collapsed=true]:overflow-hidden">
                        {!! $html !!}
                    </div>
                    <div class="relative">
                        <div aria-hidden="true" data-expand-fade hidden class="pointer-events-none absolute inset-x-0 bottom-full h-40 bg-linear-to-t from-paper to-transparent"></div>
                        <button type="button" hidden data-expand-toggle aria-controls="about-body" aria-expanded="false"
                                class="mt-6 inline-flex cursor-pointer items-center gap-2 rounded-full px-5 py-2.5 text-[15px] leading-5 font-semibold text-navy ring-1 ring-line-input transition hover:bg-navy hover:text-white hover:ring-navy">
                            <span data-expand-label>Read more</span>
                            <x-site.icon name="chevron-down" :size="18" class="transition-transform duration-200 [[aria-expanded=true]_&]:rotate-180" />
                        </button>
                    </div>
                </div>
            </div>
        </section>
    @endif
