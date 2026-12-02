{{--
    Page links for a paginator (rounded pills). Renders nothing when there is only one page.
    <x-site.pagination :paginator="$products" />
    Works with LengthAwarePaginator (numbers) and simple paginators (previous / next only).
    Call ->withQueryString() on the paginator so filters such as ?search= are kept.
--}}
@props(['paginator', 'label' => 'Pagination'])
@if ($paginator->hasPages())
    @php
        $numbered = $paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $elements = [];
        if ($numbered) {
            $window = \Illuminate\Pagination\UrlWindow::make($paginator->onEachSide(1));
            $elements = array_filter([
                $window['first'],
                is_array($window['slider']) ? '...' : null,
                $window['slider'],
                is_array($window['last']) ? '...' : null,
                $window['last'],
            ]);
        }
        $pill = 'inline-flex min-h-11 items-center justify-center gap-1.5 rounded-full text-[15px] leading-5 font-semibold no-underline transition';
        $idle = 'bg-paper text-ink ring-1 ring-line hover:ring-navy hover:text-navy';
        $off = 'bg-paper text-ink-muted/60 ring-1 ring-line cursor-not-allowed';
    @endphp
    <nav {{ $attributes->merge(['class' => 'flex flex-col items-center gap-3']) }} aria-label="{{ $label }}">
        <ul class="flex flex-wrap items-center justify-center gap-2">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="{{ $pill }} {{ $off }} px-4" aria-disabled="true"><x-site.icon name="chevron-left" :size="18" /><span class="max-sm:sr-only">Previous</span></span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $pill }} {{ $idle }} px-4"><x-site.icon name="chevron-left" :size="18" /><span class="max-sm:sr-only">Previous</span></a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="max-sm:hidden"><span class="inline-flex min-h-11 min-w-8 items-center justify-center text-ink-muted" aria-hidden="true">…</span></li>
                @else
                    @foreach ($element as $page => $url)
                        <li class="{{ $page === $paginator->currentPage() ? '' : 'max-sm:hidden' }}">
                            @if ($page === $paginator->currentPage())
                                <span aria-current="page" class="{{ $pill }} min-w-11 bg-navy px-3 font-mono text-white tabular-nums">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="{{ $pill }} {{ $idle }} min-w-11 px-3 font-mono tabular-nums" aria-label="Page {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $pill }} {{ $idle }} px-4"><span class="max-sm:sr-only">Next</span><x-site.icon name="chevron-right" :size="18" /></a>
                @else
                    <span class="{{ $pill }} {{ $off }} px-4" aria-disabled="true"><span class="max-sm:sr-only">Next</span><x-site.icon name="chevron-right" :size="18" /></span>
                @endif
            </li>
        </ul>
        @if ($numbered)
            <p class="text-body-sm text-ink-muted">Page {{ number_format($paginator->currentPage()) }} of {{ number_format($paginator->lastPage()) }}</p>
        @endif
    </nav>
@endif
