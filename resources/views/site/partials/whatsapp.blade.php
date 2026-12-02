{{-- Floating WhatsApp chat: the panel opens with a typing indicator, then the
     greeting (site.js initWhatsApp). Settings: Dashboard > Settings > WhatsApp chat. --}}
@php
    $waNumber = \App\Support\WhatsAppChat::number();
    $waLogo = 'https://res.cloudinary.com/dhxnzgb0d/image/upload/v1749666522/logo_iiokuk.svg';
    // WhatsApp glyph, viewBox 0 0 24 24 (Simple Icons, CC0)
    $waGlyph = 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z';
@endphp
@if ($waNumber !== '')
    <div class="fixed bottom-5 left-5 z-40 flex flex-col items-start gap-3" data-whatsapp
         data-whatsapp-number="{{ $waNumber }}" data-whatsapp-text="{{ \App\Support\WhatsAppChat::PREFILLED_MESSAGE }}">

        {{-- Chat panel --}}
        <div id="whatsapp-chat" role="dialog" aria-label="Chat with {{ config('app.name') }} on WhatsApp" tabindex="-1" hidden data-whatsapp-panel
             class="w-[min(340px,calc(100vw-2.5rem))] origin-bottom-left animate-wa-pop overflow-hidden rounded-lg bg-paper shadow-overlay ring-1 ring-line outline-none">
            <div class="flex items-center gap-3 px-4 py-3">
                <img src="{{ $waLogo }}" alt="{{ config('app.name') }}" width="120" height="45" class="h-auto w-[120px]" loading="lazy" decoding="async">
                <button type="button" class="ml-auto inline-grid size-9 cursor-pointer place-items-center rounded-full text-ink-muted transition hover:bg-paper-alt hover:text-ink" aria-label="Close chat" data-whatsapp-close>
                    <x-site.icon name="x" :size="18" />
                </button>
            </div>
            <div class="flex items-center gap-2 border-y border-line bg-paper-alt px-4 py-2 text-[13px] leading-5 text-ink-muted">
                <span class="relative inline-flex size-2.5 shrink-0" aria-hidden="true">
                    <span class="absolute inline-flex size-full rounded-full bg-[#25d366] opacity-60 motion-safe:animate-ping"></span>
                    <span class="relative inline-flex size-2.5 rounded-full bg-[#25d366]"></span>
                </span>
                <p class="truncate">Typically replies within minutes</p>
            </div>

            {{-- Conversation --}}
            <div class="min-h-32 bg-[#efe7dd] px-4 py-5">
                <div class="inline-flex items-center gap-1 rounded-md rounded-tl-sm bg-white px-4 py-3 shadow-raise" data-whatsapp-typing hidden aria-hidden="true">
                    @foreach (['0s', '0.15s', '0.3s'] as $delay)
                        <span class="size-2 rounded-full bg-ink-muted/60 animate-wa-typing" style="animation-delay: {{ $delay }}"></span>
                    @endforeach
                </div>
                <div class="max-w-[85%] animate-wa-pop rounded-md rounded-tl-sm bg-white px-4 pb-2 pt-3 shadow-raise" data-whatsapp-message hidden aria-live="polite">
                    <p class="text-[13px] leading-5 font-semibold text-teal-ink">{{ config('app.name') }}</p>
                    <p class="mt-0.5 text-body-sm text-ink">{{ \App\Support\WhatsAppChat::greeting() }}</p>
                    <p class="mt-1 text-right text-[11px] leading-4 text-ink-muted" data-whatsapp-time></p>
                </div>
            </div>

            <div class="p-3">
                <a href="{{ \App\Support\WhatsAppChat::link() }}" target="_blank" rel="noopener" data-whatsapp-start
                   class="flex w-full items-center justify-center gap-2 rounded-full bg-[#25d366] px-5 py-3 text-body font-semibold text-white no-underline transition hover:bg-[#128c7e]">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="{{ $waGlyph }}"/></svg>
                    Start chat
                </a>
            </div>
        </div>

        {{-- Launcher: pops in, pulses and nudges its icon (motion-safe only) --}}
        <button type="button" class="group relative inline-grid size-14 cursor-pointer place-items-center rounded-full bg-[#25d366] text-white shadow-lift transition-transform duration-150 hover:-translate-y-0.5 hover:bg-[#128c7e] motion-safe:animate-wa-enter"
                aria-controls="whatsapp-chat" aria-expanded="false" aria-label="Chat with us on WhatsApp" title="Chat with us on WhatsApp" data-whatsapp-toggle>
            <span class="pointer-events-none absolute inset-0 rounded-full bg-[#25d366] opacity-0 motion-safe:animate-wa-ring group-aria-expanded:hidden" aria-hidden="true"></span>
            <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" class="relative motion-safe:animate-wa-nudge group-aria-expanded:hidden" aria-hidden="true" focusable="false"><path d="{{ $waGlyph }}"/></svg>
            <x-site.icon name="x" :size="26" :stroke="2" class="relative hidden motion-safe:animate-wa-swap group-aria-expanded:block" />
            <span class="absolute -right-0.5 -top-0.5 inline-grid size-5 place-items-center rounded-full bg-orange text-[11px] leading-none font-bold text-on-orange ring-2 ring-paper motion-safe:animate-wa-badge" aria-hidden="true" data-whatsapp-badge>1</span>
        </button>
    </div>
@endif
