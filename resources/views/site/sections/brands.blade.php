{{-- Client logo marquee (static when reduced motion is on). --}}
@php
    $brands = [
        'v1749667216/12_gsyhhz.png', 'v1749667211/6_m1wlai.png', 'v1749667211/4_mu1rvz.png', 'v1749667212/15_hiba3d.png',
        'v1749667212/9_irittc.png', 'v1749667213/13_gag7mx.png', 'v1749667217/17_xgdday.png', 'v1749667213/10_de2nyi.png',
        'v1749667213/20_r3tuhl.png', 'v1749667213/19_z0w9ok.png', 'v1749667212/8_oxsy82.png', 'v1749667216/14_bfhyb0.png',
    ];
@endphp
    {{-- ===================== BRANDS MARQUEE ===================== --}}
    <section class="border-y border-line bg-paper py-12" aria-labelledby="brands-heading">
        <h2 id="brands-heading" class="px-4 text-center font-mono text-eyebrow text-ink-muted uppercase">Trusted by brands like</h2>
        <div class="relative mt-8 overflow-hidden [mask-image:linear-gradient(90deg,transparent,black_12%,black_88%,transparent)] motion-reduce:overflow-x-auto">
            <ul class="flex w-max animate-marquee items-center gap-14 hover:[animation-play-state:paused] motion-reduce:animate-none">
                @foreach (array_merge($brands, $brands) as $i => $brand)
                    @php $copy = $i >= count($brands); @endphp
                    <li class="flex h-16 w-[150px] shrink-0 items-center justify-center" @if ($copy) aria-hidden="true" @endif>
                        <img src="https://res.cloudinary.com/dhxnzgb0d/image/upload/w_216,f_auto,q_auto/{{ $brand }}" alt="{{ $copy ? '' : 'Brand logo ' . ($i + 1) }}" width="216" height="84" loading="lazy" decoding="async"
                             class="max-h-14 w-auto object-contain opacity-60 grayscale transition duration-300 hover:opacity-100 hover:grayscale-0">
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
