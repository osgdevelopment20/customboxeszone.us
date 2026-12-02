@extends('site.layouts.app')

@php
    \Artesaos\SEOTools\Facades\SEOMeta::setTitle('Page not found | ' . config('app.name'));
    \Artesaos\SEOTools\Facades\SEOMeta::setRobots('noindex, follow');
@endphp

@section('content')
    @php
        try {
            $popular = \App\Models\Category::where('parent_id', 0)->active()->take(8)->get(['name', 'slug']);
        } catch (\Throwable $e) {
            $popular = collect();
        }
    @endphp

    <section class="relative isolate overflow-hidden bg-paper-alt py-16 lg:py-24">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -right-40 -top-48 size-[520px] rounded-full bg-navy-tint blur-3xl"></div>
            <div class="absolute -bottom-56 -left-40 size-[480px] rounded-full bg-orange-tint blur-3xl"></div>
            <div class="absolute inset-0 [mask-image:radial-gradient(ellipse_60%_80%_at_80%_30%,black_10%,transparent_70%)]">
                <div class="cbz-dieline-art absolute inset-0 bg-teal opacity-25"></div>
            </div>
        </div>

        <div class="mx-auto grid max-w-site items-center gap-12 px-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,420px)] lg:gap-16">
            <div class="flex flex-col gap-5">
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-paper px-3 py-1.5 font-mono text-eyebrow text-orange-ink uppercase shadow-raise ring-1 ring-line">
                    <x-site.icon name="search" :size="14" />Error 404
                </span>
                <h1 class="text-display-xl text-ink">We couldn’t find that page</h1>
                <p class="max-w-[56ch] text-body-lg text-ink-muted">The link may be old or the page may have moved. Search for the box you need, or start from one of our popular categories.</p>

                <form role="search" action="{{ route('searchpage') }}" method="get" class="mt-2 flex max-w-xl gap-2">
                    <label for="nf-search" class="sr-only">Search for packaging boxes</label>
                    <div class="relative min-w-0 flex-1">
                        <x-site.icon name="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted" />
                        <input id="nf-search" name="search" type="search" placeholder="Search for packaging boxes" class="cbz-input min-h-12 rounded-full pl-10">
                    </div>
                    <x-site.button type="submit" variant="secondary">Search</x-site.button>
                </form>

                <div class="flex flex-wrap gap-3 pt-2">
                    <x-site.button :href="route('index')"><x-site.icon name="arrow-left" :size="18" />Back to home</x-site.button>
                    <x-site.button variant="outline" :href="route('allproducts')">Browse all products</x-site.button>
                </div>
            </div>

            {{-- A flat carton, die-line style --}}
            <div aria-hidden="true" class="relative mx-auto w-full max-w-[420px] max-lg:hidden">
                <svg viewBox="0 0 360 270" fill="none" class="w-full text-navy" stroke="currentColor" stroke-width="2">
                    <path d="M90 90h180v90H90z" class="fill-paper"/>
                    <path d="M90 90V30a10 10 0 0 1 10-10h70a10 10 0 0 1 10 10v60M180 180v60a10 10 0 0 1-10 10h-70a10 10 0 0 1-10-10v-60M270 90l30 12v66l-30 12" class="fill-paper"/>
                    <path stroke-dasharray="6 5" class="text-teal" stroke="currentColor" d="M180 90v90M90 90h90M90 180h90M270 90v90"/>
                    <text x="225" y="146" text-anchor="middle" class="fill-orange font-display" stroke="none" font-size="40" font-weight="700">404</text>
                </svg>
            </div>
        </div>
    </section>

    @if ($popular->isNotEmpty())
        <section class="py-14 lg:py-20">
            <div class="mx-auto max-w-site px-4 sm:px-6">
                <p class="font-mono text-eyebrow text-orange-ink uppercase">Popular categories</p>
                <h2 class="mt-3 text-display-md text-ink">Start browsing here</h2>
                <ul class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($popular as $category)
                        <li>
                            <a href="{{ route('page', $category->slug) }}" class="group flex h-full items-center justify-between gap-3 rounded-md bg-paper px-5 py-4 text-[15px] leading-5 font-semibold text-ink no-underline shadow-raise ring-1 ring-line transition hover:-translate-y-0.5 hover:text-navy hover:shadow-card">
                                {{ $category->name }}
                                <x-site.icon name="arrow-right" :size="16" class="shrink-0 text-ink-muted transition group-hover:translate-x-0.5 group-hover:text-navy" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
@endsection
