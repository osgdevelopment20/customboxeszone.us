{{-- Search results (/search-page?search=…), 24 per page. indexController@SearchPage. --}}
@extends('site.layouts.app')

@section('content')
    @php
        $eyebrow = 'font-mono text-eyebrow uppercase';
        $term = trim((string) ($search ?? ''));
        $total = $products->total();
        $suggestions = ['Mailer boxes', 'Candle boxes', 'Cosmetic boxes', 'Food boxes', 'Rigid boxes', 'Kraft boxes'];
    @endphp

    <section class="relative bg-paper">
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[360px] bg-linear-to-b from-paper-alt to-paper"></div>
        <div class="mx-auto max-w-site px-4 pb-10 pt-6 sm:px-6 lg:pb-12">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] leading-5 text-ink-muted">
                    <li class="inline-flex items-center gap-2"><a href="{{ route('index') }}" class="text-ink-muted no-underline hover:text-navy hover:underline">Home</a></li>
                    <li class="inline-flex items-center gap-2"><x-site.icon name="chevron-right" :size="14" class="text-line-input" /><span aria-current="page" class="font-medium text-ink">Search</span></li>
                </ol>
            </nav>

            <div class="mt-8 flex max-w-3xl flex-col gap-3">
                <p class="{{ $eyebrow }} text-orange-ink">Search</p>
                <h1 class="text-display-lg text-ink">
                    @if ($term !== '')
                        Results for “{{ $term }}”
                    @else
                        Search our boxes
                    @endif
                </h1>
                <p class="text-body-lg text-ink-muted">
                    We found <strong class="font-semibold text-ink">{{ number_format($total) }}</strong> {{ \Illuminate\Support\Str::plural('item', $total) }} for you!
                </p>
            </div>

            <form action="{{ route('searchpage') }}" method="GET" role="search" class="mt-6 flex max-w-2xl flex-col gap-2 sm:flex-row">
                <div class="relative min-w-0 flex-1">
                    <label for="sp-search" class="sr-only">Search for packaging boxes</label>
                    <x-site.icon name="search" :size="18" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted" />
                    <input type="search" id="sp-search" name="search" value="{{ $term }}" placeholder="Search for packaging boxes" class="cbz-input min-h-12 pl-10" autocomplete="off">
                </div>
                <x-site.button type="submit">Search</x-site.button>
            </form>
        </div>
    </section>

    <section class="pb-20 lg:pb-24" aria-label="Search results">
        <div class="mx-auto max-w-site px-4 sm:px-6">
            @if ($total === 0)
                <div class="flex flex-col items-center rounded-lg bg-paper-alt px-6 py-14 text-center">
                    <span class="grid size-14 place-items-center rounded-full bg-paper text-navy shadow-raise"><x-site.icon name="search" :size="26" /></span>
                    <h2 class="mt-5 text-display-sm text-ink">No boxes match “{{ $term }}”</h2>
                    <p class="mt-2 max-w-md text-body text-ink-muted">Try a shorter or different word, browse every product, or tell us what you need and we’ll make it to order.</p>
                    <ul class="mt-6 flex flex-wrap justify-center gap-2">
                        @foreach ($suggestions as $suggestion)
                            <li>
                                <a href="{{ route('searchpage', ['search' => \Illuminate\Support\Str::of($suggestion)->beforeLast(' ')->lower()]) }}"
                                   class="inline-flex items-center rounded-full bg-paper px-3.5 py-1.5 text-[14px] leading-5 font-medium text-ink no-underline ring-1 ring-line transition hover:text-navy hover:ring-navy">{{ $suggestion }}</a>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        <x-site.button variant="outline" :href="route('allproducts')">Browse all products</x-site.button>
                        <x-site.button :href="route('get.quotes')">Get a quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                    </div>
                </div>
            @elseif ($products->isEmpty())
                {{-- A page number past the last page --}}
                <div class="flex flex-col items-center rounded-lg bg-paper-alt px-6 py-14 text-center">
                    <h2 class="text-display-sm text-ink">No more results on this page</h2>
                    <p class="mt-2 text-body text-ink-muted">There {{ $total === 1 ? 'is' : 'are' }} {{ number_format($total) }} {{ \Illuminate\Support\Str::plural('result', $total) }} across {{ number_format($products->lastPage()) }} {{ \Illuminate\Support\Str::plural('page', $products->lastPage()) }}.</p>
                    <x-site.button variant="outline" :href="$products->url(1)" class="mt-6"><x-site.icon name="chevron-left" :size="18" />Back to page 1</x-site.button>
                </div>
            @else
                <div class="grid grid-cols-2 gap-3 sm:gap-6 md:grid-cols-3 xl:grid-cols-4">
                    @foreach ($products as $product)
                        <x-site.product-card :product="$product" :category="$product->category->first()?->name" :eager="$loop->index < 4" />
                    @endforeach
                </div>

                <div class="mt-12 flex flex-col items-center gap-3">
                    <p class="text-body-sm text-ink-muted">
                        Showing {{ number_format($products->firstItem()) }}–{{ number_format($products->lastItem()) }} of {{ number_format($total) }}
                    </p>
                    <x-site.pagination :paginator="$products" label="Search results pages" />
                </div>
            @endif
        </div>
    </section>

    @include('site.sections.cta', ['quoteHref' => route('get.quotes')])
@endsection
