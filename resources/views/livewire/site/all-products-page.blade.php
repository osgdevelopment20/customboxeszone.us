{{-- All products (/all-products): category tiles, search / category / sort filters and a "Show more" grid. App\Http\Livewire\AllProductsPage. --}}
@php
    $eyebrow = 'font-mono text-eyebrow uppercase';
    $shown = $products->count();
    $percent = $total > 0 ? min(100, round($shown / $total * 100)) : 0;
    $filtering = 'search,categoryId,sort,selectCategory,clearFilters';
    $hasFilters = trim((string) $search) !== '' || (string) $categoryId !== '' || $sort !== 'latest';
    $selectChevron = 'pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-ink-muted';
@endphp
<div>
    {{-- Categories --}}
    <section class="py-14 lg:py-16" aria-labelledby="ap-categories">
        <div class="mx-auto max-w-site px-4 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex flex-col gap-2">
                    <p class="{{ $eyebrow }} text-orange-ink">Shop by category</p>
                    <h2 id="ap-categories" class="text-display-md text-ink">Pick a category</h2>
                </div>
                @if ($selectedCategory)
                    <button type="button" wire:click="clearFilters"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-full px-4 py-2 text-[14px] leading-5 font-semibold text-navy ring-1 ring-line-input transition hover:bg-navy hover:text-white hover:ring-navy">
                        <x-site.icon name="x" :size="16" />Clear filter
                    </button>
                @endif
            </div>

            {{-- A swipe row on phones, a grid from 576px --}}
            <div class="scrollbar-none -mx-4 mt-8 flex snap-x snap-mandatory gap-3 overflow-x-auto scroll-px-4 px-4 pb-2 sm:mx-0 sm:grid sm:snap-none sm:grid-cols-3 sm:gap-4 sm:overflow-visible sm:px-0 sm:pb-0 lg:grid-cols-6">
                @foreach ($categories as $category)
                    @php
                        $categoryMedia = $category->getFirstMedia('category_img') ?? $category->getFirstMedia();
                        $isActive = (string) $category->id === (string) $categoryId;
                        $types = $category->categories->count();
                    @endphp
                    <button type="button" wire:click="selectCategory({{ $category->id }})" wire:key="cat-{{ $category->id }}" aria-pressed="{{ $isActive ? 'true' : 'false' }}"
                            class="group flex w-36 shrink-0 snap-start cursor-pointer flex-col sm:w-auto sm:min-w-0 overflow-hidden rounded-md bg-paper text-left ring-1 ring-line transition duration-200 ease-out hover:-translate-y-0.5 hover:shadow-card aria-pressed:bg-navy-tint aria-pressed:ring-2 aria-pressed:ring-navy">
                        <span class="relative block aspect-4/3 overflow-hidden bg-paper-alt">
                            @if ($categoryMedia)
                                <img src="{{ $categoryMedia->getUrl('l') }}" alt="" width="240" height="180" loading="lazy" decoding="async"
                                     class="absolute inset-0 size-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                            @else
                                <x-site.icon name="package" :size="40" :stroke="1.25" class="absolute inset-0 m-auto text-line-input" />
                            @endif
                            @if ($isActive)
                                <span class="absolute right-2 top-2 grid size-7 place-items-center rounded-full bg-navy text-white shadow-raise"><x-site.icon name="check" :size="15" :stroke="3" /></span>
                            @endif
                        </span>
                        <span class="flex flex-col gap-0.5 px-3 py-3">
                            <span class="text-[14px] leading-5 font-semibold text-ink">{{ $category->name }}</span>
                            <span class="text-[12px] leading-4 text-ink-muted">{{ $types }} {{ \Illuminate\Support\Str::plural('type', $types) }}</span>
                        </span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Filters and products --}}
    <section id="products" class="scroll-mt-28 border-t border-line bg-paper-alt py-14 lg:py-16" aria-labelledby="ap-products">
        <div class="mx-auto max-w-site px-4 sm:px-6">
            <h2 id="ap-products" class="sr-only">Products</h2>

            <div class="grid gap-3 rounded-lg bg-paper p-3 shadow-raise ring-1 ring-line sm:p-4 md:grid-cols-[minmax(0,1fr)_minmax(0,260px)_minmax(0,200px)]">
                <div class="relative min-w-0">
                    <label for="ap-search" class="sr-only">Search products</label>
                    <x-site.icon name="search" :size="18" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted" />
                    <input type="search" id="ap-search" class="cbz-input pl-10" wire:model.debounce.400ms="search" value="{{ $search }}" placeholder="Search boxes by name…" autocomplete="off">
                </div>
                <div class="relative min-w-0">
                    <label for="ap-category" class="sr-only">Filter by category</label>
                    <select id="ap-category" class="cbz-input" wire:model="categoryId">
                        <option value="" @selected($categoryId === '')>All categories</option>
                        @foreach ($categories as $category)
                            <optgroup label="{{ $category->name }}">
                                <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>All {{ $category->name }}</option>
                                @foreach ($category->categories as $subcategory)
                                    <option value="{{ $subcategory->id }}" @selected((string) $categoryId === (string) $subcategory->id)>{{ $subcategory->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <x-site.icon name="chevron-down" :size="18" :class="$selectChevron" />
                </div>
                <div class="relative min-w-0">
                    <label for="ap-sort" class="sr-only">Sort products</label>
                    <select id="ap-sort" class="cbz-input" wire:model="sort">
                        <option value="latest" @selected($sort === 'latest')>Newest first</option>
                        <option value="name_asc" @selected($sort === 'name_asc')>Name: A to Z</option>
                        <option value="name_desc" @selected($sort === 'name_desc')>Name: Z to A</option>
                    </select>
                    <x-site.icon name="chevron-down" :size="18" :class="$selectChevron" />
                </div>
            </div>

            <div class="mt-6 flex min-h-8 flex-wrap items-center justify-between gap-3">
                <p class="text-body-sm text-ink-muted" aria-live="polite" wire:loading.remove wire:target="{{ $filtering }}">
                    Showing <strong class="font-semibold text-ink">{{ number_format($shown) }}</strong> of
                    <strong class="font-semibold text-ink">{{ number_format($total) }}</strong> {{ \Illuminate\Support\Str::plural('product', $total) }}
                    @if ($selectedCategory) in <strong class="font-semibold text-ink">{{ $selectedCategory->name }}</strong>@endif
                </p>
                <p class="items-center gap-2 text-body-sm text-ink-muted" wire:loading.inline-flex wire:target="{{ $filtering }}">
                    <x-site.icon name="loader" :size="16" class="animate-spin" />Loading products…
                </p>
                @if ($hasFilters)
                    <button type="button" wire:click="clearFilters" class="cursor-pointer text-[14px] leading-5 font-semibold text-navy underline decoration-1 underline-offset-4 hover:decoration-2">Reset filters</button>
                @endif
            </div>

            @if ($total === 0)
                <div class="mt-6 flex flex-col items-center rounded-lg bg-paper px-6 py-14 text-center ring-1 ring-line">
                    <span class="grid size-14 place-items-center rounded-full bg-navy-tint text-navy"><x-site.icon name="search" :size="26" /></span>
                    <h3 class="mt-5 text-display-xs text-ink">No products found</h3>
                    <p class="mt-2 max-w-md text-body text-ink-muted">Try a different search term or category, or tell us what you need and we’ll make it to order.</p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <x-site.button variant="outline" wire:click="clearFilters">Reset filters</x-site.button>
                        <x-site.button :href="route('get.quotes')">Get a quote <x-site.icon name="arrow-right" :size="18" /></x-site.button>
                    </div>
                </div>
            @else
                <div class="mt-4 grid grid-cols-2 gap-3 transition-opacity sm:gap-6 md:grid-cols-3 xl:grid-cols-4" wire:loading.class="opacity-50" wire:target="{{ $filtering }}">
                    @foreach ($products as $product)
                        <x-site.product-card :product="$product" :category="$product->category->first()?->name" :eager="$loop->index < 4" wire:key="prod-{{ $product->id }}" />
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
                    <p class="text-body-sm text-ink-muted">Showing {{ number_format($shown) }} of {{ number_format($total) }} {{ \Illuminate\Support\Str::plural('product', $total) }}</p>
                    <div class="h-1.5 w-60 max-w-full overflow-hidden rounded-full bg-line" aria-hidden="true">
                        <div class="h-full rounded-full bg-navy transition-[width] duration-500" style="width: {{ $percent }}%"></div>
                    </div>
                    @if ($shown < $total)
                        <x-site.button variant="outline" wire:click="loadMore" wire:loading.attr="disabled" wire:target="loadMore" class="mt-2">
                            <span wire:loading.remove wire:target="loadMore" class="inline-flex items-center gap-2">Show more boxes <span class="font-normal text-ink-muted">({{ number_format($total - $shown) }} more)</span> <x-site.icon name="chevron-down" :size="18" /></span>
                            <span wire:loading.inline-flex wire:target="loadMore" class="items-center gap-2"><x-site.icon name="loader" :size="18" class="animate-spin" />Loading…</span>
                        </x-site.button>
                    @endif
                </div>
            @endif
        </div>
    </section>
</div>
