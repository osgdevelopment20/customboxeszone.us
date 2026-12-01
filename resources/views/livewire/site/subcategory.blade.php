{{-- Sub-category (e.g. /retail-boxes): its products, loaded 12 at a time. Rendered by PageRenderer. --}}
@php
    $category = $subCategoryToProducts;
    $parent = $category->procategories;
    $faqs = array_values(json_decode((string) $category->faqs, true) ?: []);
    $faqs = count($faqs) ? $faqs : default_faqs();
    $eyebrow = 'font-mono text-eyebrow uppercase';
    $shown = $displayedProducts->count();
    $percent = $totalProducts ? min(100, round($shown / $totalProducts * 100)) : 100;
    $crumbs = [['Home', route('index')], ['Box by industry', route('allcategories')]];
    if ($parent) {
        $crumbs[] = [$parent->name, route('page', $parent->slug)];
    }
    $crumbs[] = [$category->name, null];
@endphp
<div>
    @include('site.sections.category-hero', [
        'crumbs' => $crumbs,
        'eyebrow' => $parent?->name,
        'title' => $category->title ?: $category->name,
        'intro' => $category->description,
        'count' => $totalProducts,
        'countLabel' => \Illuminate\Support\Str::plural('style', $totalProducts),
        'quoteKey' => 'quote-' . $category->slug,
    ])

    {{-- Products --}}
    <section id="styles" class="scroll-mt-28 py-16 lg:py-20">
        <div class="mx-auto max-w-site px-4 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="flex max-w-2xl flex-col gap-3">
                    <p class="{{ $eyebrow }} text-orange-ink">{{ $parent?->name ?? 'Custom packaging' }}</p>
                    <h2 class="text-display-lg text-ink">All {{ $category->name }}</h2>
                    <p class="text-body-lg text-ink-muted">{{ number_format($totalProducts) }} {{ \Illuminate\Support\Str::plural('style', $totalProducts) }}, each printed to your exact size, quantity and finish.</p>
                </div>
                <x-site.button variant="outline" href="#quote">Get a quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
            </div>

            @if ($totalProducts === 0)
                <div class="mt-10 rounded-lg bg-paper-alt p-10 text-center">
                    <p class="text-display-xs text-ink">New styles are on the way</p>
                    <p class="mt-2 text-body text-ink-muted">Tell us what you need in the quote form and we'll make it to order.</p>
                </div>
            @else
                <div class="mt-10 grid grid-cols-2 gap-3 sm:gap-6 md:grid-cols-3 xl:grid-cols-4">
                    @foreach ($displayedProducts as $product)
                        <x-site.product-card :product="$product" :eager="$loop->index < 4" wire:key="product-{{ $product->id }}" />
                    @endforeach
                </div>

                {{-- Placeholders while the next batch loads --}}
                <div wire:loading.grid wire:target="loadMore" class="mt-6 grid-cols-2 gap-3 sm:gap-6 md:grid-cols-3 xl:grid-cols-4" aria-hidden="true">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="overflow-hidden rounded-md bg-paper ring-1 ring-line">
                            <div class="aspect-square animate-pulse bg-paper-alt"></div>
                            <div class="flex items-center justify-between gap-3 p-4">
                                <div class="h-4 w-2/3 animate-pulse rounded-full bg-paper-alt"></div>
                                <div class="size-10 animate-pulse rounded-full bg-paper-alt"></div>
                            </div>
                        </div>
                    @endfor
                </div>

                <div class="mt-12 flex flex-col items-center gap-4">
                    <p class="text-body-sm text-ink-muted" aria-live="polite">Showing {{ number_format($shown) }} of {{ number_format($totalProducts) }} {{ \Illuminate\Support\Str::plural('style', $totalProducts) }}</p>
                    <div class="h-1.5 w-60 max-w-full overflow-hidden rounded-full bg-line" aria-hidden="true">
                        <div class="h-full rounded-full bg-navy transition-[width] duration-500" style="width: {{ $percent }}%"></div>
                    </div>
                    @if ($hasMoreProducts)
                        <x-site.button variant="outline" wire:click="loadMore" wire:loading.attr="disabled" wire:target="loadMore" class="mt-2">
                            <span wire:loading.remove wire:target="loadMore" class="inline-flex items-center gap-2">Show more boxes <x-site.icon name="chevron-down" :size="18" /></span>
                            <span wire:loading.inline-flex wire:target="loadMore" class="items-center gap-2"><x-site.icon name="loader" :size="18" class="animate-spin" />Loading…</span>
                        </x-site.button>
                    @endif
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
