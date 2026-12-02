{{-- Business transparency: who we are and how to reach us (about, contact and policy pages).
     Pass 'withCards' => false where the page already shows the contact cards. --}}
@php
    $withCards = $withCards ?? true;
    $email = merchant_contact_email();
    $phone = merchant_contact_phone();
    $tel = preg_replace('/[^0-9+]/', '', $phone);
    $addresses = business_addresses();
@endphp
<section class="border-t border-line bg-paper py-16 lg:py-20" aria-labelledby="transparency-heading">
    <div class="mx-auto grid max-w-site gap-8 px-4 sm:px-6 {{ $withCards ? 'lg:grid-cols-[minmax(0,1fr)_minmax(0,1.15fr)] lg:gap-16' : '' }}">
        <div class="flex flex-col gap-4 {{ $withCards ? '' : 'max-w-3xl' }}">
            <p class="font-mono text-eyebrow text-teal-ink uppercase">Who you're buying from</p>
            <h2 id="transparency-heading" class="text-display-md text-ink">Business Transparency</h2>
            <p class="text-body text-ink-muted">
                {{ config('app.name') }} is a custom packaging supplier serving customers across the United States.
                Product pages show packaging styles and options; final pricing, production time, shipping cost,
                and artwork approval are confirmed in writing before payment is collected.
            </p>
            <p class="text-body text-ink-muted">
                Customers can contact us before or after placing a quote request at
                <a href="mailto:{{ $email }}" class="font-medium text-navy underline">{{ $email }}</a>
                or <a href="tel:{{ $tel }}" class="font-medium text-navy underline">{{ $phone }}</a>.
            </p>
        </div>

        @if ($withCards)
        <ul class="grid content-start gap-3">
            <li>
                <a href="mailto:{{ $email }}" class="group flex h-full items-start gap-4 rounded-md bg-paper-alt p-5 no-underline ring-1 ring-line transition hover:bg-paper hover:shadow-card">
                    <span class="grid size-11 shrink-0 place-items-center rounded-[12px] bg-orange-tint text-orange-ink"><x-site.icon name="mail" :size="22" /></span>
                    <span class="min-w-0">
                        <span class="block text-[13px] leading-5 text-ink-muted">Email</span>
                        <span class="block text-[15px] leading-6 font-semibold break-all text-ink group-hover:text-navy">{{ $email }}</span>
                    </span>
                </a>
            </li>
            <li>
                <a href="tel:{{ $tel }}" class="group flex h-full items-start gap-4 rounded-md bg-paper-alt p-5 no-underline ring-1 ring-line transition hover:bg-paper hover:shadow-card">
                    <span class="grid size-11 shrink-0 place-items-center rounded-[12px] bg-teal-tint text-teal-ink"><x-site.icon name="phone" :size="22" /></span>
                    <span class="min-w-0">
                        <span class="block text-[13px] leading-5 text-ink-muted">Phone</span>
                        <span class="block text-[15px] leading-6 font-semibold text-ink group-hover:text-navy">{{ $phone }}</span>
                    </span>
                </a>
            </li>
            @if (count($addresses))
                <li>
                    <div class="flex h-full items-start gap-4 rounded-md bg-paper-alt p-5 ring-1 ring-line">
                        <span class="grid size-11 shrink-0 place-items-center rounded-[12px] bg-navy-tint text-navy"><x-site.icon name="map-pin" :size="22" /></span>
                        <div class="min-w-0">
                            <p class="text-[13px] leading-5 text-ink-muted">{{ count($addresses) === 1 ? 'Business address' : 'Business addresses' }}</p>
                            @foreach ($addresses as $address)
                                <p class="text-[15px] leading-6 font-semibold text-ink">{{ $address }}</p>
                            @endforeach
                        </div>
                    </div>
                </li>
            @endif
        </ul>
        @endif
    </div>
</section>
