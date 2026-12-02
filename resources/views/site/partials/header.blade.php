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
            @livewire('cart-counter', [], key('site-cart-counter'))
            <x-site.button :href="route('get.quotes')" class="max-lg:hidden">Get a quote</x-site.button>
            <button type="button" class="inline-grid size-11 place-items-center rounded-full text-ink hover:bg-paper-alt lg:hidden"
                    aria-label="Open menu" aria-controls="site-drawer" aria-expanded="false" data-drawer-open>
                <x-site.icon name="menu" :size="24" />
            </button>
        </div>
    </div>
</header>

{{-- Category nav with mega menus. Desktop only; phones use the drawer below.
     Menu images use data-defer-src: the closed panels are only visibility:hidden, so
     native lazy-loading would fetch them all with the page (site.js initDeferredImages). --}}
<nav class="relative z-30 border-b border-line bg-paper max-lg:hidden" aria-label="Main" data-megamenu>
    <div class="mx-auto max-w-site px-6">
        <ul class="flex items-center gap-8">
            @foreach ($menus as $menu)
                @if (count($menu['groups']))
                    <li>
                        <button type="button" class="{{ $navLink }} group cursor-pointer aria-expanded:text-navy aria-expanded:after:opacity-100"
                                aria-expanded="false" aria-controls="mega-{{ $menu['id'] }}" data-megamenu-trigger>
                            {{ $menu['label'] }}
                            <x-site.icon name="chevron-down" :size="16" class="text-ink-muted transition-transform duration-200 group-aria-expanded:rotate-180 group-aria-expanded:text-navy" />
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
        @if (count($menu['groups']))
            @php
                $firstSub = collect($menu['groups'][0]['subs'])->firstWhere('preview') ?? $menu['groups'][0]['subs'][0];
            @endphp
            <div id="mega-{{ $menu['id'] }}" data-megamenu-panel data-open="false"
                 class="invisible absolute inset-x-0 top-full -translate-y-2 opacity-0 transition duration-200 ease-out data-[open=true]:visible data-[open=true]:translate-y-0 data-[open=true]:opacity-100">
                <div class="mx-auto max-w-site px-6 pt-3">
                    <div class="grid min-h-[400px] grid-cols-[256px_minmax(0,1fr)_300px] overflow-hidden rounded-lg bg-paper shadow-overlay ring-1 ring-black/5" data-mega-rail>

                        {{-- Group rail: hover or focus switches the list --}}
                        <div class="flex flex-col gap-1 bg-paper-alt p-3">
                            <p class="px-3 pb-1 pt-2 font-mono text-eyebrow text-ink-muted uppercase">{{ $menu['label'] }}</p>
                            <div role="tablist" aria-orientation="vertical" aria-label="{{ $menu['label'] }}" class="flex flex-col gap-1">
                                @foreach ($menu['groups'] as $gi => $group)
                                    <button type="button" role="tab" id="mega-{{ $menu['id'] }}-tab-{{ $gi }}" aria-controls="mega-{{ $menu['id'] }}-pane-{{ $gi }}"
                                            aria-selected="{{ $gi === 0 ? 'true' : 'false' }}" tabindex="{{ $gi === 0 ? '0' : '-1' }}" data-mega-group
                                            class="group/tab flex cursor-pointer items-center justify-between gap-3 rounded-[12px] px-3 py-2.5 text-left text-ink-muted transition duration-150 hover:bg-white/60 hover:text-ink aria-selected:bg-paper aria-selected:text-navy aria-selected:shadow-raise">
                                        <span class="min-w-0">
                                            <span class="block truncate text-[15px] leading-5 font-semibold">{{ $group['name'] }}</span>
                                            <span class="block text-[12px] leading-4 text-ink-muted">{{ count($group['subs']) }} {{ Str::plural('style', count($group['subs'])) }}</span>
                                        </span>
                                        <x-site.icon name="chevron-right" :size="16" :stroke="2" class="shrink-0 -translate-x-1 text-orange opacity-0 transition duration-150 group-aria-selected/tab:translate-x-0 group-aria-selected/tab:opacity-100" />
                                    </button>
                                @endforeach
                            </div>
                            <div class="mt-auto rounded-[12px] bg-navy-deep p-4 text-white" data-surface="dark">
                                <p class="font-display text-[17px] leading-6 font-semibold text-white">Don't see your box?</p>
                                <p class="mt-1 text-[13px] leading-[18px] text-ink-inverse-muted">We make any size and shape, from 100 boxes.</p>
                                <a href="{{ route('get.quotes') }}" class="mt-3 inline-flex items-center gap-1.5 text-[13px] leading-5 font-semibold text-orange no-underline hover:underline">Describe your box <x-site.icon name="arrow-right" :size="14" :stroke="2" /></a>
                            </div>
                        </div>

                        {{-- Styles in the selected group --}}
                        <div class="flex min-w-0 flex-col px-7 py-6">
                            @foreach ($menu['groups'] as $gi => $group)
                                <div role="tabpanel" id="mega-{{ $menu['id'] }}-pane-{{ $gi }}" aria-labelledby="mega-{{ $menu['id'] }}-tab-{{ $gi }}" data-mega-pane @if ($gi > 0) hidden @endif>
                                    <div class="flex items-end justify-between gap-4 border-b border-line pb-4">
                                        <div>
                                            <p class="font-mono text-eyebrow text-orange-ink uppercase">{{ count($group['subs']) }} {{ Str::plural('style', count($group['subs'])) }}</p>
                                            <h3 class="mt-1 text-display-sm text-ink">{{ $group['name'] }}</h3>
                                        </div>
                                        <a href="{{ $group['url'] }}" class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[14px] leading-5 font-semibold text-navy no-underline ring-1 ring-line transition hover:bg-navy hover:text-white hover:ring-navy">View all <x-site.icon name="arrow-right" :size="16" /></a>
                                    </div>
                                    <ul class="mt-4 grid grid-cols-2 gap-x-3 gap-y-1">
                                        @foreach ($group['subs'] as $sub)
                                            <li>
                                                <a href="{{ $sub['url'] }}" data-mega-item data-preview="{{ $sub['preview'] }}" data-name="{{ $sub['name'] }}"
                                                   class="group/item flex items-center gap-3 rounded-[12px] p-2 no-underline transition duration-150 hover:bg-paper-alt focus-visible:bg-paper-alt">
                                                    <span class="size-12 shrink-0 overflow-hidden rounded-[10px] bg-paper-alt ring-1 ring-line">
                                                        @if ($sub['thumb'])
                                                            <img src="{{ blank_image_src() }}" data-defer-src="{{ $sub['thumb'] }}" alt="" width="48" height="48" loading="lazy" decoding="async" class="size-full object-cover transition-transform duration-300 group-hover/item:scale-110">
                                                        @else
                                                            <x-site.icon name="package" :size="22" class="m-auto mt-3 text-line-input" />
                                                        @endif
                                                    </span>
                                                    <span class="min-w-0 flex-1 text-[15px] leading-5 font-medium text-ink transition-colors group-hover/item:text-navy">{{ $sub['name'] }}</span>
                                                    <x-site.icon name="arrow-right" :size="16" :stroke="2" class="shrink-0 -translate-x-1 text-orange opacity-0 transition duration-150 group-hover/item:translate-x-0 group-hover/item:opacity-100 group-focus-visible/item:translate-x-0 group-focus-visible/item:opacity-100" />
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                            <ul class="mt-auto flex flex-wrap gap-x-6 gap-y-2 border-t border-line pt-4 text-[13px] leading-5 text-ink-muted">
                                <li class="inline-flex items-center gap-2"><x-site.icon name="palette" :size="16" class="text-teal-ink" />Free design support</li>
                                <li class="inline-flex items-center gap-2"><x-site.icon name="package" :size="16" class="text-teal-ink" />3D proof before printing</li>
                                <li class="inline-flex items-center gap-2"><x-site.icon name="layers" :size="16" class="text-teal-ink" />From 100 boxes</li>
                            </ul>
                        </div>

                        {{-- Preview: follows the style under the pointer --}}
                        <div class="relative m-3 ml-0 overflow-hidden rounded-[14px] bg-navy-deep" data-surface="dark" aria-hidden="true">
                            @if ($firstSub['preview'])
                                <img src="{{ blank_image_src() }}" data-defer-src="{{ $firstSub['preview'] }}" alt="" width="440" height="440" loading="lazy" decoding="async" data-mega-preview-img
                                     class="absolute inset-0 size-full object-cover transition duration-300 ease-out">
                            @else
                                <img src="" alt="" hidden data-mega-preview-img class="absolute inset-0 size-full object-cover transition duration-300 ease-out">
                            @endif
                            <div class="absolute inset-0 bg-linear-to-t from-navy-deep from-10% via-navy-deep/40 via-45% to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 p-5">
                                <p class="font-mono text-eyebrow text-orange uppercase">Featured style</p>
                                <p class="mt-1.5 font-display text-[22px] leading-7 font-semibold text-white" data-mega-preview-name>{{ $firstSub['name'] }}</p>
                                <a href="{{ $firstSub['url'] }}" tabindex="-1" data-mega-preview-link class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2 text-[13px] leading-5 font-semibold text-navy-deep no-underline transition hover:bg-orange hover:text-on-orange">
                                    Shop now <x-site.icon name="arrow-right" :size="14" :stroke="2" />
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
</nav>

{{-- Dims the page under an open mega menu (site.js toggles data-open) --}}
<div class="pointer-events-none invisible fixed inset-0 z-20 bg-navy-deep/25 opacity-0 backdrop-blur-[2px] transition duration-200 data-[open=true]:pointer-events-auto data-[open=true]:visible data-[open=true]:opacity-100 max-lg:hidden"
     data-open="false" data-megamenu-backdrop aria-hidden="true"></div>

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
                @if (count($menu['groups']))
                    <details class="group border-b border-line">
                        <summary class="flex cursor-pointer list-none items-center justify-between py-4 text-title text-ink [&::-webkit-details-marker]:hidden">
                            {{ $menu['label'] }}
                            <x-site.icon name="chevron-down" class="text-ink-muted transition-transform duration-150 group-open:rotate-180" />
                        </summary>
                        <div class="flex flex-col gap-5 pb-5">
                            @foreach ($menu['groups'] as $group)
                                <div>
                                    <a href="{{ $group['url'] }}" class="font-mono text-eyebrow text-navy uppercase no-underline">{{ $group['name'] }}</a>
                                    <ul class="mt-2 flex flex-col gap-1">
                                        @foreach ($group['subs'] as $sub)
                                            <li>
                                                <a href="{{ $sub['url'] }}" class="flex items-center gap-3 rounded-[10px] py-1.5 text-body text-ink no-underline">
                                                    <span class="size-9 shrink-0 overflow-hidden rounded-[8px] bg-paper-alt ring-1 ring-line">
                                                        @if ($sub['thumb'])<img src="{{ $sub['thumb'] }}" alt="" width="36" height="36" loading="lazy" class="size-full object-cover">@endif
                                                    </span>
                                                    {{ $sub['name'] }}
                                                </a>
                                            </li>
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
