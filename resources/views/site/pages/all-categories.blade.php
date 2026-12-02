{{-- Box by industry (/box-by-industry): every top-level category, the buying guide and FAQs. PagesController@AllCategories. --}}
@extends('site.layouts.app')

@section('schema')
    {{-- WebPage, BreadcrumbList and ItemList schema --}}
    {!! $data['schemaWebPage'] !!}
    {!! $data['breadcrumbScript'] !!}
    {!! $data['listSchema'] !!}
@endsection

@section('content')
    @php
        $eyebrow = 'font-mono text-eyebrow uppercase';
        $count = $categories->count();
    @endphp

    @include('site.sections.category-hero', [
        'crumbs' => [['Home', route('index')], ['Box by industry', null]],
        'eyebrow' => 'Box by industry',
        'title' => 'Custom Boxes and Packaging by Industry',
        'intro' => '<p>Custom packaging by industry: retail, food, cosmetic, apparel and display boxes. Compare what each sector’s packaging must do, then order with free dielines.</p>',
        'count' => $count,
        'countLabel' => \Illuminate\Support\Str::plural('category', $count),
        'quoteKey' => 'quote-box-by-industry',
    ])

    {{-- Categories --}}
    <section id="styles" class="scroll-mt-28 py-16 lg:py-20">
        <div class="mx-auto max-w-site px-4 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="flex max-w-2xl flex-col gap-3">
                    <p class="{{ $eyebrow }} text-orange-ink">Shop by industry</p>
                    <h2 class="text-display-lg text-ink">Choose your category</h2>
                    <p class="text-body-lg text-ink-muted">We found {{ number_format($count) }} {{ \Illuminate\Support\Str::plural('category', $count) }} for you, each with box styles printed to your exact size, quantity and finish.</p>
                </div>
                <x-site.button variant="outline" :href="route('allproducts')">See all products <x-site.icon name="arrow-right" :size="18" /></x-site.button>
            </div>

            <div class="mt-10 grid grid-cols-2 gap-3 sm:gap-6 md:grid-cols-3 xl:grid-cols-4">
                @foreach ($categories as $category)
                    <x-site.category-card :category="$category" :eager="$loop->index < 4" />
                @endforeach
            </div>
        </div>
    </section>

    <div class="border-t border-line"></div>
    @include('site.sections.steps')
    @include('site.sections.finishes')

    @include('site.sections.about', [
        'label' => 'Buying guide',
        'heading' => 'Packaging by industry',
        'intro' => 'What packaging in each sector has to do, which box formats solve it, and where to go next.',
        'html' => view('site.partials.industry-guide')->render(),
    ])

    @include('site.sections.faqs', [
        'faqs' => default_faqs(),
        'heading' => 'Packaging FAQs',
    ])

    @include('site.sections.cta')
@endsection
