{{-- Side rail for the quote pages: how it works, then a way to talk to a person. --}}
@php
    $phone = trim((string) sys_settings('phone'));
    $tel = preg_replace('/[^0-9+]/', '', $phone);
    $email = trim((string) sys_settings('email'));
    $steps = [
        ['Send your specs', 'Size, quantity and artwork, or just an idea. We’ll fill in the gaps.'],
        ['Get your price', 'A specialist emails your full quote within 24 hours.'],
        ['Approve a free 3D proof', 'See your box before anything is printed.'],
        ['We print and ship', '8–12 business days after approval, shipped flat for free.'],
    ];
@endphp
<div class="flex flex-col gap-5">
    <div class="rounded-lg bg-paper p-6 shadow-card ring-1 ring-line">
        <p class="font-mono text-eyebrow text-orange-ink uppercase">How it works</p>
        <ol class="relative mt-5 flex flex-col gap-5">
            <span aria-hidden="true" class="cbz-dieline-y absolute bottom-3 left-[13px] top-3"></span>
            @foreach ($steps as $i => [$title, $text])
                <li class="relative grid grid-cols-[28px_minmax(0,1fr)] gap-3">
                    <span class="grid size-7 place-items-center rounded-full bg-navy font-mono text-[12px] font-semibold text-white ring-4 ring-paper">{{ $i + 1 }}</span>
                    <span>
                        <span class="block text-[15px] leading-5 font-semibold text-ink">{{ $title }}</span>
                        <span class="mt-1 block text-[13px] leading-[18px] text-ink-muted">{{ $text }}</span>
                    </span>
                </li>
            @endforeach
        </ol>
    </div>

    @if ($phone || $email)
        <div class="rounded-lg bg-navy-deep p-6 text-white" data-surface="dark">
            <p class="text-display-xs text-white">Prefer to talk it through?</p>
            <p class="mt-1.5 text-[14px] leading-5 text-ink-inverse-muted">Our packaging specialists are happy to help you choose a style, size and finish.</p>
            <div class="mt-5 flex flex-col gap-2.5">
                @if ($phone)
                    <a href="tel:{{ $tel }}" class="flex items-center gap-3 rounded-md bg-white/5 px-4 py-3 text-[15px] leading-5 font-semibold text-white no-underline ring-1 ring-white/10 transition hover:bg-white/10">
                        <x-site.icon name="phone" :size="18" class="text-orange" />{{ $phone }}
                    </a>
                @endif
                @if ($email)
                    <a href="mailto:{{ $email }}" class="flex items-center gap-3 rounded-md bg-white/5 px-4 py-3 text-[15px] leading-5 font-semibold break-all text-white no-underline ring-1 ring-white/10 transition hover:bg-white/10">
                        <x-site.icon name="mail" :size="18" class="text-orange" />{{ $email }}
                    </a>
                @endif
            </div>
        </div>
    @endif
</div>
