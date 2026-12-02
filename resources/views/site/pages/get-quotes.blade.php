{{-- /get-quotes: the full custom quote form. SEO (noindex) is set by PagesController::GetQuotepage. --}}
@extends('site.layouts.app')

@section('content')
    @include('site.partials.quote-hero', [
        'crumbs' => [['Home', route('index')], ['Get a quote', null]],
        'title' => 'Get a custom quote',
        'intro' => 'Tell us about your boxes and a packaging specialist will email your full price within 24 hours. No payment is taken now.',
    ])

    <section class="bg-paper-alt pb-20 lg:pb-24">
        <div class="relative z-10 mx-auto -mt-20 grid max-w-site items-start gap-6 px-4 sm:px-6 lg:-mt-24 lg:grid-cols-[minmax(0,1fr)_380px] lg:gap-8">
            <livewire:get-quote-form />
            <aside class="lg:sticky lg:top-28" aria-label="How it works">
                @include('site.partials.quote-aside')
            </aside>
        </div>
    </section>

    @include('site.sections.brands')
@endsection
