{{-- /instant-quote form (redesign): the chosen product (?item_id=) beside the full quote form. --}}
@php
    $productTitle = $product ? ($product->product_title ?: $product->product_name) : null;
    $media = $product ? $product->getMedia('product_gallery')->first() : null;
    if ($product && ! $media) {
        $media = $product->getMedia('product_front_image')->first() ?: $product->getMedia('product_back_image')->first();
    }
@endphp
<div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_380px] lg:gap-8">
    <form wire:submit.prevent="saveQuote" novalidate enctype="multipart/form-data"
          class="flex flex-col gap-7 rounded-lg bg-paper p-5 shadow-lift ring-1 ring-line sm:p-8 lg:p-10">
        <div>
            <h2 class="text-display-sm text-ink">Tell us about your boxes</h2>
            <p class="mt-1.5 text-[15px] leading-[22px] text-ink-muted">Only your email is required. The more you share, the more accurate your price.</p>
        </div>
        @include('livewire.site.partials.quote-fields', ['withReferrer' => false])
    </form>

    <aside class="flex flex-col gap-5 lg:sticky lg:top-28" aria-label="{{ $product ? 'Your product' : 'How it works' }}">
        @if ($product)
            <div class="overflow-hidden rounded-lg bg-paper shadow-card ring-1 ring-line">
                <div class="aspect-[4/3] bg-paper-alt">
                    @if ($media)
                        <img src="{{ $media->getUrl('l') }}" alt="{{ $media->name ?: $productTitle }}" width="590" height="443" decoding="async" class="size-full object-contain">
                    @else
                        <span class="grid size-full place-items-center text-line-input"><x-site.icon name="package" :size="56" :stroke="1" /></span>
                    @endif
                </div>
                <div class="flex flex-col gap-3 p-6">
                    <p class="font-mono text-eyebrow text-orange-ink uppercase">Quoting for</p>
                    <h2 class="text-display-xs text-ink">{{ $productTitle }}</h2>
                    @if (filled(strip_tags((string) $product->product_detail)))
                        <div class="line-clamp-4 text-[14px] leading-[22px] text-ink-muted [&_a]:text-navy [&_p+p]:mt-2">{!! clean_editor_html($product->product_detail) !!}</div>
                    @endif
                    <a href="{{ route('page', $product->slug) }}" target="_blank" rel="noopener" class="inline-flex w-fit items-center gap-1.5 text-[14px] leading-5 font-semibold text-navy no-underline hover:underline">
                        View product page <x-site.icon name="arrow-right" :size="16" />
                    </a>
                </div>
            </div>
        @endif
        @include('site.partials.quote-aside')
    </aside>
</div>
