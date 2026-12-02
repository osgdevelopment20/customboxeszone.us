@extends('backend.layouts.app')
@section('title')
    Generate Sitemap
@endsection
@section('contents')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-1">Sitemaps</h5>
                    <p class="text-muted mb-0">Rebuild the sitemaps search engines read. The merchant feeds are rebuilt too, with the selection saved below.</p>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-lg-5">
                            <ul class="text-muted ps-3 mb-4">
                                <li class="mb-1">Lists every active product, category and blog post</li>
                                <li class="mb-1">Adds the product images for Google Image search</li>
                                <li>Run it after adding, removing or renaming pages</li>
                            </ul>
                            <form method="post" action="{{ route('dashboard.sitemap.generate') }}" data-generating="Generating…">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-label">
                                    <i class="ri-road-map-line label-icon align-middle fs-16 me-2"></i> Generate sitemap
                                </button>
                            </form>
                        </div>
                        <div class="col-lg-7">
                            @foreach ($sitemapFiles as $file)
                                @include('backend.pages.sitemap.partials.file', ['file' => $file])
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-1">Google Merchant Feed</h5>
                    <p class="text-muted mb-0">Choose categories or products to leave out, then generate the feed. Your selection is saved and reused every time the feed is generated.</p>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-lg-7">
                            <form method="post" action="{{ route('dashboard.sitemap.merchant-feed') }}" data-generating="Saving and generating…">
                                @csrf

                                @if ($errors->any())
                                    <div class="alert alert-danger">The selection could not be saved: {{ $errors->first() }}</div>
                                @endif

                                <div class="mb-4">
                                    <label for="exclude_category_ids" class="form-label">Exclude categories</label>
                                    <select class="form-control" id="exclude_category_ids" name="exclude_category_ids[]" multiple>
                                        @foreach ($categoryOptions as $id => $label)
                                            <option value="{{ $id }}" @selected(in_array($id, old('exclude_category_ids', $selectedCategoryIds)))>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Every product in a selected category is left out. Selecting a main category also leaves out all of its sub categories. The number is how many active products it covers.</small>
                                </div>

                                <div class="mb-4">
                                    <label for="exclude_product_ids" class="form-label">Exclude products</label>
                                    <select class="form-control" id="exclude_product_ids" name="exclude_product_ids[]" multiple>
                                        @foreach ($selectedProducts as $product)
                                            <option value="{{ $product->id }}" selected>{{ \App\Http\Controllers\Backend\SitemapController::productLabel($product) }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Type at least 2 letters of a product name, or its ID, to find it. These products are left out even when their category is not.</small>
                                </div>

                                <button type="submit" class="btn btn-success btn-label">
                                    <i class="ri-shopping-bag-line label-icon align-middle fs-16 me-2"></i> Save &amp; generate feed
                                </button>
                            </form>
                        </div>

                        <div class="col-lg-5">
                            @if ($filtersSaved)
                                <div class="alert alert-info mb-3">
                                    The saved selection leaves out <strong>{{ number_format($excludedProducts) }}</strong> of {{ number_format($activeProducts) }} active products.
                                </div>
                            @else
                                <div class="alert alert-warning mb-3">
                                    Nothing saved yet. The categories the feed has always left out are pre-selected
                                    ({{ number_format($excludedProducts) }} of {{ number_format($activeProducts) }} active products).
                                    Click <strong>Save &amp; generate feed</strong> to keep or change them.
                                </div>
                            @endif

                            <p class="text-muted small mb-3">
                                Whatever is selected, products whose name, title, URL or meta description mention CBD, THC, cannabis, vapes, tobacco,
                                cigarettes, pre-rolls and similar are always left out, because Google Shopping does not allow them.
                                Products without an image are skipped too, since Google requires one.
                            </p>

                            @foreach ($feedFiles as $file)
                                @include('backend.pages.sitemap.partials.file', ['file' => $file])
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('scripts')
    <script>
        $(function () {
            $('#exclude_category_ids').select2({
                placeholder: 'Select categories to leave out',
                width: '100%',
                closeOnSelect: false,
            });

            $('#exclude_product_ids').select2({
                placeholder: 'Search products to leave out',
                width: '100%',
                minimumInputLength: 2,
                ajax: {
                    url: @json(route('dashboard.sitemap.products')),
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return { q: params.term };
                    },
                    cache: true,
                },
            });

            // Generation takes a few seconds: stop double submits and say what is happening.
            $('form[data-generating]').on('submit', function () {
                var button = $(this).find('button[type="submit"]');
                button.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' + $(this).data('generating')
                );
            });
        });
    </script>
@endpush
