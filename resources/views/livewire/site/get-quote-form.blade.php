{{-- /get-quotes form (redesign). Fields live in the shared partial. --}}
<div>
    <form wire:submit.prevent="saveQuote" novalidate enctype="multipart/form-data"
          class="flex flex-col gap-7 rounded-lg bg-paper p-5 shadow-lift ring-1 ring-line sm:p-8 lg:p-10">
        <div>
            <h2 class="text-display-sm text-ink">Tell us about your boxes</h2>
            <p class="mt-1.5 text-[15px] leading-[22px] text-ink-muted">Only your email is required. The more you share, the more accurate your price.</p>
        </div>
        @include('livewire.site.partials.quote-fields', ['withReferrer' => true])
    </form>
</div>
