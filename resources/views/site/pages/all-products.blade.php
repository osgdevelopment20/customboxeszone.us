{{-- All products (/all-products). PagesController@AllProducts; the filters and grid are the all-products-page Livewire component. --}}
@extends('site.layouts.app')

@section('content')
    @php
        $phone = trim((string) sys_settings('phone'));
        $tel = preg_replace('/[^0-9+]/', '', $phone);
    @endphp
    <section class="relative isolate overflow-hidden bg-navy-deep text-ink-inverse" data-surface="dark">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -left-48 -top-56 size-[680px] rounded-full bg-navy opacity-70 blur-3xl"></div>
            <div class="absolute -bottom-64 right-[-12%] size-[560px] rounded-full bg-teal opacity-25 blur-3xl"></div>
            <div class="absolute inset-0 [mask-image:radial-gradient(ellipse_60%_90%_at_90%_30%,black_20%,transparent_75%)]">
                <div class="cbz-dieline-art absolute inset-0 bg-teal opacity-30"></div>
            </div>
        </div>
        <div class="mx-auto flex max-w-site flex-col gap-6 px-4 pb-14 pt-8 sm:px-6 lg:pb-16 lg:pt-10">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] leading-5 text-ink-inverse-muted">
                    <li class="inline-flex items-center gap-2"><a href="{{ route('index') }}" class="text-ink-inverse-muted no-underline hover:text-white hover:underline">Home</a></li>
                    <li class="inline-flex items-center gap-2"><x-site.icon name="chevron-right" :size="14" class="text-white/40" /><span aria-current="page" class="font-medium text-white">All products</span></li>
                </ol>
            </nav>
            <div class="flex flex-wrap items-center gap-2 text-[13px] leading-5 font-medium">
                <span class="inline-flex items-center gap-2 rounded-full bg-orange/15 px-3 py-1.5 text-orange ring-1 ring-orange/30">Full catalogue</span>
            </div>
            <h1 class="text-display-xl text-white">All Products</h1>
            <span aria-hidden="true" class="-mt-2 block h-1.5 w-28 rounded-full bg-linear-to-r from-orange to-orange/0"></span>
            <p class="max-w-[62ch] text-body-lg text-ink-inverse-muted">
                Browse our full packaging range, pick a box, set your size and quantity — then request a custom quote.
                Final price, shipping, and production time are confirmed before payment.
            </p>
            <div class="flex flex-wrap items-center gap-3">
                <x-site.button variant="light" href="#products">Browse products <x-site.icon name="chevron-down" :size="18" /></x-site.button>
                <x-site.button variant="outline-light" :href="route('get.quotes')">Get a free quote</x-site.button>
                @if ($phone)
                    <x-site.button variant="text" :href="'tel:' . $tel" class="text-white"><x-site.icon name="phone" :size="18" />{{ $phone }}</x-site.button>
                @endif
            </div>
        </div>
    </section>

    @livewire('all-products-page')

    @include('site.sections.cta', ['quoteHref' => route('get.quotes')])
@endsection
