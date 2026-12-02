{{-- Google reviews: rating panel beside a carousel. Needs $googleReviews and $overallRating. --}}
@php
    $eyebrow = 'font-mono text-eyebrow uppercase';
    $rating = (float) (($overallRating ?? null) ?: 4.3);
    $googleProfile = 'https://www.google.com/maps/place/Custom+Boxes+Zone+-+Custom+Packaging+Wholesale/@40.6317823,-73.968912,17z/data=!3m1!4b1!4m6!3m5!1s0x89c2458f5f0f88df:0xa323ea2a45d756d6!8m2!3d40.6317823!4d-73.9663371!16s%2Fg%2F11h6lrtrvh';
@endphp
    {{-- ===================== REVIEWS ===================== --}}
    <section id="reviews" class="scroll-mt-28 py-20 lg:py-24" data-carousel>
        <div class="mx-auto grid max-w-site gap-6 px-4 sm:px-6 lg:grid-cols-[360px_minmax(0,1fr)] lg:gap-8">
            <div class="relative isolate flex flex-col overflow-hidden rounded-lg bg-navy-deep p-8 text-white" data-surface="dark">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
                    <div class="absolute -right-24 -top-24 size-72 rounded-full bg-navy opacity-80 blur-3xl"></div>
                </div>
                <p class="{{ $eyebrow }} text-orange">Reviews</p>
                <h2 class="mt-3 text-display-md text-white">What our customers say</h2>
                <div class="mt-8 flex items-end gap-2">
                    <span class="font-display text-[72px] leading-[0.85] font-bold tabular-nums">{{ number_format($rating, 1) }}</span>
                    <span class="pb-1 text-body text-ink-inverse-muted">/ 5</span>
                </div>
                <span class="mt-3 inline-flex gap-1 text-orange" role="img" aria-label="Rated {{ number_format($rating, 1) }} out of 5">
                    @for ($s = 1; $s <= 5; $s++)
                        <x-site.icon name="star" :size="22" :stroke="1.5" class="{{ $s <= floor($rating) ? 'fill-current' : '' }}" />
                    @endfor
                </span>
                <p class="mt-2 text-body-sm text-ink-inverse-muted">Based on 40 Google reviews</p>
                <div class="mt-auto flex flex-wrap items-center gap-3 pt-8">
                    <x-site.button variant="light" size="sm" :href="$googleProfile" target="_blank" rel="noopener">Review us on Google</x-site.button>
                    @if ($googleReviews && $googleReviews->count() > 2)
                        <div class="ml-auto flex gap-2">
                            <button type="button" class="inline-grid size-10 cursor-pointer place-items-center rounded-full bg-white/10 text-white ring-1 ring-white/20 hover:bg-white/20 disabled:cursor-default disabled:opacity-35" aria-label="Previous reviews" data-carousel-prev><x-site.icon name="chevron-left" /></button>
                            <button type="button" class="inline-grid size-10 cursor-pointer place-items-center rounded-full bg-white/10 text-white ring-1 ring-white/20 hover:bg-white/20 disabled:cursor-default disabled:opacity-35" aria-label="Next reviews" data-carousel-next><x-site.icon name="chevron-right" /></button>
                        </div>
                    @endif
                </div>
            </div>

            @if ($googleReviews && $googleReviews->count())
                <ul class="scrollbar-none flex min-w-0 snap-x snap-mandatory gap-5 overflow-x-auto pb-2" data-carousel-track>
                    @foreach ($googleReviews as $review)
                        <li class="shrink-0 basis-[85%] snap-start sm:basis-[calc((100%_-_20px)/2)]">
                            <figure class="flex h-full flex-col rounded-md bg-paper p-7 shadow-raise ring-1 ring-line">
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex gap-0.5 text-orange-ink" role="img" aria-label="Rated {{ (int) $review->rating }} out of 5">
                                        @for ($s = 1; $s <= 5; $s++)
                                            <x-site.icon name="star" :size="18" :stroke="1.5" class="{{ $s <= $review->rating ? 'fill-current' : '' }}" />
                                        @endfor
                                    </span>
                                    <svg aria-hidden="true" width="36" height="28" viewBox="0 0 36 28" class="text-orange-tint"><path fill="currentColor" d="M0 28V16.8C0 7.4 5 1.8 14.4 0l1.6 4.4C10.6 6 8.2 9 7.8 13.4H15V28H0Zm21 0V16.8C21 7.4 26 1.8 35.4 0L37 4.4C31.6 6 29.2 9 28.8 13.4H36V28H21Z"/></svg>
                                </div>
                                <blockquote class="mt-5 line-clamp-6 text-body text-ink">{{ $review->review_text }}</blockquote>
                                <a href="{{ route('review.detail', $review->id) }}" class="mt-3 text-body-sm font-medium text-navy underline underline-offset-[3px] hover:decoration-2">Read the full review</a>
                                <figcaption class="mt-auto flex items-center gap-3 border-t border-line pt-5">
                                    @if ($review->reviewer_photo)
                                        <img src="{{ $review->reviewer_photo }}" alt="" width="44" height="44" loading="lazy" referrerpolicy="no-referrer" class="size-11 rounded-full object-cover ring-2 ring-white shadow-raise">
                                    @else
                                        <span class="grid size-11 place-items-center rounded-full bg-navy-tint text-[14px] leading-none font-semibold text-navy" aria-hidden="true">{{ Str::upper(Str::substr($review->reviewer_name, 0, 2)) }}</span>
                                    @endif
                                    <span class="min-w-0">
                                        <span class="block truncate text-[15px] leading-5 font-semibold text-ink">{{ $review->reviewer_name }}</span>
                                        <span class="block text-[13px] leading-[18px] text-ink-muted">Google review</span>
                                    </span>
                                </figcaption>
                            </figure>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
