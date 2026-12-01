@extends('site.layouts.app')

{{-- FAQPage structured data for the FAQs shown on the homepage --}}
@section('schema')
    {!! Spatie\SchemaOrg\Schema::fAQPage()
        ->mainEntity(collect(default_faqs())->map(fn ($faq) => Spatie\SchemaOrg\Schema::question()
            ->name($faq['question'])
            ->acceptedAnswer(Spatie\SchemaOrg\Schema::answer()->text($faq['answer'])))->all())
        ->toScript() !!}
@endsection

@section('content')
    <livewire:home-page />
@endsection
