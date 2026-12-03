{{-- One Google review: the review card beside the overall rating and recent reviews. --}}
@extends('site.layouts.app')

@php
    $eyebrow = 'font-mono text-eyebrow uppercase';
    $googleProfile = 'https://www.google.com/maps/place/Custom+Boxes+Zone+-+Custom+Packaging+Wholesale/@40.6317823,-73.968912,17z/data=!3m1!4b1!4m6!3m5!1s0x89c2458f5f0f88df:0xa323ea2a45d756d6!8m2!3d40.6317823!4d-73.9663371!16s%2Fg%2F11h6lrtrvh';
    $date = $review->review_date ? \Illuminate\Support\Carbon::parse($review->review_date) : null;
    $overall = (float) ($overallRating ?: 4.3);
    $stars = (int) $review->rating;
    // Google serves avatars at the size in the URL (=w36-h36…); ask for a sharper one.
    $avatar = fn ($url) => $url ? preg_replace('/=w\d+-h\d+/', '=w128-h128', $url) : null;
    $initials = fn ($name) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim((string) $name), 0, 2));

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Review',
        'itemReviewed' => [
            '@type' => 'LocalBusiness',
            'name' => 'Custom Boxes Zone',
            'image' => asset('og_image.jpeg'),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Brooklyn',
                'addressRegion' => 'NY',
                'addressCountry' => 'US',
            ],
        ],
        'reviewRating' => [
            '@type' => 'Rating',
            'ratingValue' => (string) $review->rating,
            'bestRating' => '5',
            'worstRating' => '1',
        ],
        'author' => array_filter([
            '@type' => 'Person',
            'name' => $review->reviewer_name,
            'image' => $review->reviewer_photo ?: null,
        ]),
        'datePublished' => $date ? $date->toIso8601String() : null,
        'reviewBody' => $review->review_text,
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'Custom Boxes Zone',
        ],
    ];
@endphp

@section('schema')
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')
    <section class="relative isolate bg-paper">
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[420px] bg-linear-to-b from-paper-alt to-paper"></div>
        <div class="mx-auto max-w-site px-4 pb-16 pt-6 sm:px-6 lg:pb-24">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] leading-5 text-ink-muted">
                    <li class="inline-flex items-center gap-2"><a href="{{ route('index') }}" class="text-ink-muted no-underline hover:text-navy hover:underline">Home</a></li>
                    <li class="inline-flex items-center gap-2"><x-site.icon name="chevron-right" :size="14" class="text-line-input" /><a href="{{ route('index') }}" data-scroll-target="reviews" class="text-ink-muted no-underline hover:text-navy hover:underline">Customer reviews</a></li>
                    <li class="inline-flex items-center gap-2"><x-site.icon name="chevron-right" :size="14" class="text-line-input" /><span aria-current="page" class="font-medium text-ink">{{ $review->reviewer_name }}</span></li>
                </ol>
            </nav>

            <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px] lg:gap-8">
                {{-- The review --}}
                <figure class="relative flex min-w-0 flex-col rounded-lg bg-paper p-6 shadow-card ring-1 ring-line sm:p-10 lg:self-start">
                    <svg aria-hidden="true" width="72" height="56" viewBox="0 0 36 28" class="pointer-events-none absolute right-10 top-10 text-orange-tint max-sm:hidden"><path fill="currentColor" d="M0 28V16.8C0 7.4 5 1.8 14.4 0l1.6 4.4C10.6 6 8.2 9 7.8 13.4H15V28H0Zm21 0V16.8C21 7.4 26 1.8 35.4 0L37 4.4C31.6 6 29.2 9 28.8 13.4H36V28H21Z"/></svg>

                    <p class="{{ $eyebrow }} text-orange-ink">Customer review</p>
                    <div class="mt-5 flex items-center gap-4">
                        @if ($review->reviewer_photo)
                            <img src="{{ $avatar($review->reviewer_photo) }}" alt="" width="64" height="64" referrerpolicy="no-referrer" class="size-16 shrink-0 rounded-full object-cover shadow-raise ring-2 ring-white">
                        @else
                            <span class="grid size-16 shrink-0 place-items-center rounded-full bg-navy-tint text-[20px] leading-none font-semibold text-navy" aria-hidden="true">{{ $initials($review->reviewer_name) }}</span>
                        @endif
                        <div class="min-w-0">
                            <h1 class="text-display-sm text-ink">{{ $review->reviewer_name }}</h1>
                            <p class="mt-1 text-[14px] leading-5 text-ink-muted">
                                @if ($review->reviewer_reviews_count)
                                    {{ number_format($review->reviewer_reviews_count) }} {{ \Illuminate\Support\Str::plural('review', (int) $review->reviewer_reviews_count) }} on Google
                                @else
                                    Google reviewer
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-x-4 gap-y-2">
                        <span class="inline-flex gap-1 text-orange-ink" role="img" aria-label="Rated {{ $stars }} out of 5">
                            @for ($s = 1; $s <= 5; $s++)
                                <x-site.icon name="star" :size="22" :stroke="1.5" class="{{ $s <= $stars ? 'fill-current' : '' }}" />
                            @endfor
                        </span>
                        <span class="rounded-full bg-orange-tint px-2.5 py-0.5 font-mono text-[13px] leading-5 font-semibold text-orange-ink">{{ $stars }}/5 stars</span>
                        @if ($date)
                            <time datetime="{{ $date->toDateString() }}" class="text-[14px] leading-5 text-ink-muted">{{ $date->format('F j, Y') }}</time>
                        @endif
                    </div>

                    <blockquote class="mt-6 whitespace-pre-line text-[19px] leading-[31px] text-ink sm:text-[21px] sm:leading-[34px]">{{ trim((string) $review->review_text) }}</blockquote>

                    <figcaption class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6">
                        <span class="inline-flex items-center gap-3 text-[14px] leading-5 text-ink-muted">
                            <svg aria-hidden="true" width="22" height="22" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.6-.4-3.9z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-7.9l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.6-.4-3.9z"/></svg>
                            This review was posted on <span class="font-semibold text-ink">Google</span>
                        </span>
                        <x-site.button variant="text" size="sm" :href="$googleProfile" target="_blank" rel="noopener">See all reviews on Google</x-site.button>
                    </figcaption>
                </figure>

                {{-- Overall rating and recent reviews --}}
                <aside class="flex min-w-0 flex-col gap-6" aria-label="More reviews">
                    <div class="relative isolate flex flex-col overflow-hidden rounded-lg bg-navy-deep p-8 text-white" data-surface="dark">
                        <div aria-hidden="true" class="pointer-events-none absolute -right-24 -top-24 -z-10 size-72 rounded-full bg-navy opacity-80 blur-3xl"></div>
                        <p class="{{ $eyebrow }} text-orange">Overall rating</p>
                        <div class="mt-5 flex items-end gap-2">
                            <span class="font-display text-[72px] leading-[0.85] font-bold tabular-nums">{{ number_format($overall, 1) }}</span>
                            <span class="pb-1 text-body text-ink-inverse-muted">/ 5</span>
                        </div>
                        <span class="mt-3 inline-flex gap-1 text-orange" role="img" aria-label="Rated {{ number_format($overall, 1) }} out of 5">
                            @for ($s = 1; $s <= 5; $s++)
                                <x-site.icon name="star" :size="22" :stroke="1.5" class="{{ $s <= floor($overall) || ($s == floor($overall) + 1 && $overall - floor($overall) >= 0.5) ? 'fill-current' : '' }}" />
                            @endfor
                        </span>
                        <p class="mt-2 text-body-sm text-ink-inverse-muted">Based on {{ number_format((int) $totalReviews) }} reviews</p>
                        <p class="mt-6 text-body-sm text-ink-inverse-muted">Had a great experience with us? We’d love to hear about it.</p>
                        <div class="mt-4">
                            <x-site.button variant="light" block :href="$googleProfile" target="_blank" rel="noopener">Write a review on Google</x-site.button>
                        </div>
                    </div>

                    @if ($recentReviews->isNotEmpty())
                        <div class="rounded-lg bg-paper p-6 ring-1 ring-line">
                            <h2 class="text-display-xs text-ink">Recent reviews</h2>
                            <ul class="mt-4 flex flex-col divide-y divide-line" role="list">
                                @foreach ($recentReviews as $recent)
                                    <li class="group relative flex gap-3 py-4 first:pt-0 last:pb-0">
                                        @if ($recent->reviewer_photo)
                                            <img src="{{ $avatar($recent->reviewer_photo) }}" alt="" width="40" height="40" loading="lazy" referrerpolicy="no-referrer" class="size-10 shrink-0 rounded-full object-cover">
                                        @else
                                            <span class="grid size-10 shrink-0 place-items-center rounded-full bg-navy-tint text-[13px] leading-none font-semibold text-navy" aria-hidden="true">{{ $initials($recent->reviewer_name) }}</span>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-x-2">
                                                <a href="{{ route('review.detail', $recent->id) }}" class="text-[14px] leading-5 font-semibold text-ink no-underline after:absolute after:inset-0 group-hover:text-navy group-hover:underline">{{ $recent->reviewer_name }}</a>
                                                <span class="inline-flex gap-0.5 text-orange-ink" role="img" aria-label="Rated {{ (int) $recent->rating }} out of 5">
                                                    @for ($s = 1; $s <= 5; $s++)
                                                        <x-site.icon name="star" :size="12" :stroke="1.5" class="{{ $s <= $recent->rating ? 'fill-current' : '' }}" />
                                                    @endfor
                                                </span>
                                            </div>
                                            <p class="mt-1 line-clamp-2 text-[13px] leading-5 text-ink-muted">{{ $recent->review_text }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>

    @include('site.sections.promises')
    @include('site.sections.cta', ['quoteHref' => route('get.quotes')])
@endsection
