{{-- Buying-flow progress: Configure → Cart → Checkout. Param: $current (1, 2 or 3). --}}
@php
    $steps = [1 => 'Configure', 2 => 'Cart', 3 => 'Checkout'];
@endphp
<ol class="flex items-center gap-2 text-[13px] leading-5 font-semibold" aria-label="Checkout progress">
    @foreach ($steps as $n => $label)
        @php
            $done = $n < $current;
            $now = $n === $current;
        @endphp
        @if ($n > 1)
            <li aria-hidden="true" class="h-px w-5 sm:w-8 {{ $done || $now ? 'bg-navy' : 'bg-line' }}"></li>
        @endif
        <li class="inline-flex items-center gap-2 {{ $now ? 'text-ink' : ($done ? 'text-navy' : 'text-ink-muted') }}" @if ($now) aria-current="step" @endif>
            <span class="grid size-7 shrink-0 place-items-center rounded-full font-mono text-[12px] {{ $now ? 'bg-navy text-white shadow-raise' : ($done ? 'bg-navy-tint text-navy' : 'bg-paper text-ink-muted ring-1 ring-line') }}">
                @if ($done)
                    <x-site.icon name="check" :size="14" :stroke="2.5" />
                @else
                    {{ $n }}
                @endif
            </span>
            <span class="{{ $now ? '' : 'max-sm:sr-only' }}">{{ $label }}@if ($done)<span class="sr-only"> (done)</span>@endif</span>
        </li>
    @endforeach
</ol>
