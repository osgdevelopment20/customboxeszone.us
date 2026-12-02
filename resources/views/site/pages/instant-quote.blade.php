{{-- /instant-quote (?item_id=): quote form for one product. PagesController::GetQuote sets no SEO of its own. --}}
@extends('site.layouts.app')

@section('content')
    @include('site.partials.quote-hero', [
        'crumbs' => [['Home', route('index')], ['Proceed to Checkout', null]],
        'title' => 'Proceed to checkout',
        'intro' => 'Confirm your box details and a packaging specialist will email your full price within 24 hours. No payment is taken now.',
    ])

    <section class="bg-paper-alt pb-20 lg:pb-24">
        <div class="relative z-10 mx-auto -mt-20 max-w-site px-4 sm:px-6 lg:-mt-24">
            @livewire('get-checkout-form', ['item_id' => request()->query('item_id')])
        </div>
    </section>

    @include('site.sections.brands')
@endsection
