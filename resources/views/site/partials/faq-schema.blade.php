{{-- FAQPage JSON-LD. @include('site.partials.faq-schema', ['faqs' => [['question' => …, 'answer' => …], …]]) --}}
@php
    $faqItems = collect($faqs ?? [])
        ->filter(fn ($f) => filled($f['question'] ?? null) && filled($f['answer'] ?? null))
        ->map(fn ($f) => Spatie\SchemaOrg\Schema::question()
            ->name(trim(strip_tags($f['question'])))
            ->acceptedAnswer(Spatie\SchemaOrg\Schema::answer()->text(trim(strip_tags($f['answer'])))))
        ->values()
        ->all();
@endphp
@if (count($faqItems))
    {!! Spatie\SchemaOrg\Schema::fAQPage()->mainEntity($faqItems)->toScript() !!}
@endif
