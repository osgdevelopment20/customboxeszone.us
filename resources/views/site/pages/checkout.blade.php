{{-- /checkout. SEO (noindex) is set by PagesController::CheckoutPage, which sends an empty cart back to /cart. --}}
@extends('site.layouts.app')

@section('content')
    <section class="relative bg-paper">
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[360px] bg-linear-to-b from-paper-alt to-paper"></div>
        <div class="mx-auto max-w-site px-4 pb-20 pt-6 sm:px-6 lg:pb-24">
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] leading-5 text-ink-muted">
                    <li><a href="{{ route('index') }}" class="text-ink-muted no-underline hover:text-navy hover:underline">Home</a></li>
                    <li class="inline-flex items-center gap-2"><x-site.icon name="chevron-right" :size="14" class="text-line-input" /><a href="{{ route('cart.quote') }}" class="text-ink-muted no-underline hover:text-navy hover:underline">Cart</a></li>
                    <li class="inline-flex items-center gap-2"><x-site.icon name="chevron-right" :size="14" class="text-line-input" /><span aria-current="page" class="font-medium text-ink">Checkout</span></li>
                </ol>
            </nav>
            @livewire('checkout-page')
        </div>
    </section>
@endsection
