{{-- Top-level category (e.g. /retail-packaging): its box styles (sub-categories). Rendered by PageRenderer. --}}
@php
    $category = $categoryToSubCategory;
    $subs = $category->categories;
    $faqs = array_values(json_decode((string) $category->faqs, true) ?: []);
    $faqs = count($faqs) ? $faqs : default_faqs();
    $eyebrow = 'font-mono text-eyebrow uppercase';
    $type = $category->by_industry ? 'Box by industry' : ($category->by_material ? 'Box by material' : ($category->by_style ? 'Box by style' : 'Custom packaging'));
@endphp
<div>
    @include('site.sections.category-hero', [
        'crumbs' => [['Home', route('index')], ['Box by industry', route('allcategories')], [$category->name, null]],
        'eyebrow' => $type,
        'title' => $category->title ?: $category->name,
        'intro' => $category->description,
        'count' => $subs->count(),
        'countLabel' => \Illuminate\Support\Str::plural('style', $subs->count()),
        'quoteKey' => 'quote-' . $category->slug,
    ])

    {{-- Box styles --}}
    <section id="styles" class="scroll-mt-28 py-16 lg:py-20">
        <div class="mx-auto max-w-site px-4 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="flex max-w-2xl flex-col gap-3">
                    <p class="{{ $eyebrow }} text-orange-ink">Shop {{ $category->name }}</p>
                    <h2 class="text-display-lg text-ink">Choose your box style</h2>
                    <p class="text-body-lg text-ink-muted">{{ number_format($subs->count()) }} {{ \Illuminate\Support\Str::plural('style', $subs->count()) }}, each printed to your exact size, quantity and finish.</p>
                </div>
                <x-site.button variant="outline" href="#quote">Get a quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
            </div>

            @if ($subs->isEmpty())
                <div class="mt-10 rounded-lg bg-paper-alt p-10 text-center">
                    <p class="text-display-xs text-ink">New styles are on the way</p>
                    <p class="mt-2 text-body text-ink-muted">Tell us what you need in the quote form and we'll make it to order.</p>
                </div>
            @else
                <div class="mt-10 grid grid-cols-2 gap-3 sm:gap-6 md:grid-cols-3 xl:grid-cols-4">
                    @foreach ($subs as $sub)
                        <x-site.category-card :category="$sub" :eager="$loop->index < 4" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div class="border-t border-line"></div>
    @include('site.sections.steps')
    @include('site.sections.finishes')

    @include('site.sections.about', [
        'label' => 'Buying guide',
        'heading' => $category->name,
        'html' => $category->detail,
    ])

    @include('site.sections.faqs', [
        'faqs' => $faqs,
        'heading' => $category->name . ' FAQs',
        'intro' => 'What customers ask most before ordering ' . \Illuminate\Support\Str::lower($category->name) . '.',
    ])

    @include('site.sections.cta')

    @section('schema')
        {!! $schemaData['webpage'] !!}
        {!! $schemaData['breadcrumb'] !!}
        {!! $schemaData['itemList'] !!}
        @include('site.partials.faq-schema', ['faqs' => $faqs])
    @endsection
</div>
