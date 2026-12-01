@php
    $tel = preg_replace('/[^0-9+]/', '', $phone);
    $logo = 'https://res.cloudinary.com/dhxnzgb0d/image/upload/v1749666522/logo_iiokuk.svg';
    $navLink = 'relative inline-flex items-center gap-1 py-4 text-label text-ink no-underline hover:text-navy after:absolute after:inset-x-0 after:-bottom-px after:h-[3px] after:bg-navy after:opacity-0 aria-[current=page]:after:opacity-100';
@endphp

{{-- Utility bar: one true promise, phone and email. Desktop only. --}}
<div class="bg-navy-deep max-lg:hidden" data-surface="dark">
    <div class="mx-auto flex min-h-9 max-w-site items-center justify-between gap-4 px-6 text-[13px] leading-[18px] text-ink-inverse-muted">
        <p class="inline-flex items-center gap-2"><span class="inline-block size-1.5 rounded-full bg-orange" aria-hidden="true"></span>Free design support · 3D proof before printing · Free shipping</p>
        <ul class="flex items-center gap-6">
            @if ($phone)
                <li><a href="tel:{{ $tel }}" class="inline-flex items-center gap-2 text-ink-inverse no-underline hover:underline"><x-site.icon name="phone" :size="16" />{{ $phone }}</a></li>
            @endif
            @if ($email)
                <li><a href="mailto:{{ $email }}" class="inline-flex items-center gap-2 text-ink-inverse no-underline hover:underline"><x-site.icon name="mail" :size="16" />{{ $email }}</a></li>
            @endif
        </ul>
    </div>
</div>

{{-- Main row: sticks on scroll and gains a shadow (site.js sets data-stuck). --}}
<header class="sticky top-0 z-40 border-b border-line bg-paper transition-shadow duration-150 data-[stuck=true]:shadow-raise" data-site-header>
    <div class="mx-auto flex max-w-site flex-wrap items-center gap-x-4 gap-y-3 px-4 py-3 sm:px-6 lg:min-h-20 lg:flex-nowrap lg:gap-x-8 lg:py-0">
        <a href="{{ route('index') }}" class="block w-[140px] shrink-0 lg:w-[188px]" title="{{ config('app.name') }} home">
            <img src="{{ $logo }}" alt="{{ config('app.name') }}" width="188" height="70" class="h-auto w-full" fetchpriority="high" decoding="async">
        </a>

        <form role="search" action="{{ route('searchpage') }}" method="get" class="relative order-last basis-full lg:order-none lg:max-w-[520px] lg:flex-1 lg:basis-auto" data-search>
            <label for="site-search" class="sr-only">Search for packaging boxes</label>
            <x-site.icon name="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted" />
            <input id="site-search" name="search" type="search" autocomplete="off" placeholder="Search for packaging boxes"
                   class="cbz-input rounded-full border-transparent bg-paper-alt pl-11 hover:border-line-input"
                   role="combobox" aria-expanded="false" aria-controls="site-search-results" aria-autocomplete="list"
                   data-search-input data-endpoint="{{ route('search') }}">
            <ul id="site-search-results" role="listbox" aria-label="Suggestions" hidden
                class="absolute inset-x-0 top-full z-50 mt-1 max-h-80 overflow-y-auto rounded-md border border-line bg-paper py-1 shadow-raise"
                data-search-results></ul>
        </form>

        <div class="ml-auto flex items-center gap-1 lg:gap-4">
            @livewire('cart-counter', ['design' => 'site'], key('site-cart-counter'))
            <x-site.button :href="route('get.quotes')" class="max-lg:hidden">Get a quote</x-site.button>
            <button type="button" class="inline-grid size-11 place-items-center rounded-full text-ink hover:bg-paper-alt lg:hidden"
                    aria-label="Open menu" aria-controls="site-drawer" aria-expanded="false" data-drawer-open>
                <x-site.icon name="menu" :size="24" />
            </button>
        </div>
    </div>
</header>

{{-- Category nav with mega menus. Desktop only; phones use the drawer below. --}}
<nav class="relative z-30 border-b border-line bg-paper max-lg:hidden" aria-label="Main" data-megamenu>
    <div class="mx-auto max-w-site px-6">
        <ul class="flex items-center gap-8">
            @foreach ($menus as $menu)
                @if ($menu['groups']->isNotEmpty())
                    <li>
                        <button type="button" class="{{ $navLink }} group cursor-pointer aria-expanded:text-navy aria-expanded:after:opacity-100"
                                aria-expanded="false" aria-controls="mega-{{ $menu['id'] }}" data-megamenu-trigger>
                            {{ $menu['label'] }}
                            <x-site.icon name="chevron-down" :size="16" class="text-ink-muted transition-transform duration-150 group-aria-expanded:rotate-180 group-aria-expanded:text-navy" />
                        </button>
                    </li>
                @endif
            @endforeach
            <li><a href="{{ route('allproducts') }}" class="{{ $navLink }}" @if (request()->routeIs('allproducts')) aria-current="page" @endif>All products</a></li>
            <li><a href="{{ route('blog.page') }}" class="{{ $navLink }}" @if (request()->routeIs('blog.*')) aria-current="page" @endif>Blog</a></li>
            <li><a href="{{ route('aboutUs') }}" class="{{ $navLink }}" @if (request()->routeIs('aboutUs')) aria-current="page" @endif>About us</a></li>
            <li><a href="{{ route('contactUs') }}" class="{{ $navLink }}" @if (request()->routeIs('contactUs')) aria-current="page" @endif>Contact us</a></li>
        </ul>
    </div>

    @foreach ($menus as $menu)
        @if ($menu['groups']->isNotEmpty())
            <div id="mega-{{ $menu['id'] }}" class="absolute inset-x-0 top-full" hidden data-megamenu-panel>
                <div class="mx-auto max-w-site px-6 pt-2">
                    <div class="grid grid-cols-[minmax(0,1fr)_240px] gap-8 rounded-lg bg-paper p-8 shadow-overlay ring-1 ring-black/5">
                        <div class="grid grid-cols-[repeat(auto-fit,minmax(140px,1fr))] gap-x-6 gap-y-8">
                            @foreach ($menu['groups'] as $group)
                                <div>
                                    <h3 class="mb-3 font-mono text-eyebrow uppercase">
                                        <a href="{{ route('page', $group->slug) }}" class="text-navy no-underline hover:underline">{{ $group->name }}</a>
                                    </h3>
                                    <ul class="flex flex-col gap-2">
                                        @foreach ($group->categories as $sub)
                                            <li><a href="{{ route('page', $sub->slug) }}" class="text-body-sm text-ink no-underline hover:text-navy hover:underline">{{ $sub->name }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                        <aside class="flex flex-col gap-3 self-start rounded-md bg-navy-deep p-6 text-white" data-surface="dark">
                            <p class="font-display text-display-xs text-white">Don't see your box?</p>
                            <p class="text-body-sm text-ink-inverse-muted">We make any size and shape from 100 boxes, with free design support and a 3D proof.</p>
                            <x-site.button variant="light" size="sm" :href="route('get.quotes')" class="self-start">Describe your box</x-site.button>
                        </aside>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
</nav>

{{-- Mobile drawer --}}
<div id="site-drawer" class="fixed inset-0 z-50 lg:hidden" hidden data-drawer>
    <div class="absolute inset-0 bg-navy-deep/50" data-drawer-close></div>
    <div class="absolute inset-y-0 right-0 flex w-full max-w-sm flex-col bg-paper shadow-overlay" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="flex items-center justify-between border-b border-line px-4 py-3">
            <img src="{{ $logo }}" alt="" width="120" height="45" class="h-auto w-[120px]" loading="lazy">
            <button type="button" class="inline-grid size-11 place-items-center rounded-full text-ink hover:bg-paper-alt" aria-label="Close menu" data-drawer-close>
                <x-site.icon name="x" :size="24" />
            </button>
        </div>
        <nav class="flex-1 overflow-y-auto px-4" aria-label="Mobile">
            @foreach ($menus as $menu)
                @if ($menu['groups']->isNotEmpty())
                    <details class="group border-b border-line">
                        <summary class="flex cursor-pointer list-none items-center justify-between py-4 text-title text-ink [&::-webkit-details-marker]:hidden">
                            {{ $menu['label'] }}
                            <x-site.icon name="chevron-down" class="text-ink-muted transition-transform duration-150 group-open:rotate-180" />
                        </summary>
                        <div class="flex flex-col gap-5 pb-5">
                            @foreach ($menu['groups'] as $group)
                                <div>
                                    <a href="{{ route('page', $group->slug) }}" class="font-mono text-eyebrow uppercase text-navy no-underline">{{ $group->name }}</a>
                                    <ul class="mt-2 flex flex-col gap-2">
                                        @foreach ($group->categories as $sub)
                                            <li><a href="{{ route('page', $sub->slug) }}" class="block py-1 text-body text-ink no-underline">{{ $sub->name }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </details>
                @endif
            @endforeach
            @foreach ([['allproducts', 'All products'], ['blog.page', 'Blog'], ['aboutUs', 'About us'], ['contactUs', 'Contact us']] as [$route, $label])
                <a href="{{ route($route) }}" class="block border-b border-line py-4 text-title text-ink no-underline">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="flex flex-col gap-3 border-t border-line p-4">
            <x-site.button :href="route('get.quotes')" block>Get a quote</x-site.button>
            @if ($phone)
                <a href="tel:{{ $tel }}" class="inline-flex items-center gap-2 text-body-sm text-ink no-underline"><x-site.icon name="phone" :size="16" class="text-navy" />{{ $phone }}</a>
            @endif
            @if ($email)
                <a href="mailto:{{ $email }}" class="inline-flex items-center gap-2 text-body-sm text-ink no-underline"><x-site.icon name="mail" :size="16" class="text-navy" />{{ $email }}</a>
            @endif
        </div>
    </div>
</div>
