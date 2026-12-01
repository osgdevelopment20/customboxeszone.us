{{--
    Form field: label, control (slot), then an error or a hint.
    <x-site.field label="Email" for="q-email" required :error="$errors->first('email')">
        <input id="q-email" class="cbz-input" ...>
    </x-site.field>
    The control should set aria-invalid and aria-describedby="{for}-error" / "{for}-hint" itself.
    size="sm" tightens the label for compact forms such as the homepage quote panel.
--}}
@props(['label' => null, 'for' => null, 'required' => false, 'hint' => null, 'error' => null, 'size' => 'md'])
@php($sm = $size === 'sm')
<div {{ $attributes->merge(['class' => 'flex min-w-0 flex-col ' . ($sm ? 'gap-1.5' : 'gap-2')]) }}>
    @if ($label)
        <label @if ($for) for="{{ $for }}" @endif class="flex items-baseline justify-between gap-2 text-ink {{ $sm ? 'text-[13px] leading-[18px] font-semibold' : 'text-label' }}">
            <span>{{ $label }}</span>
            @if ($required)
                <span class="{{ $sm ? 'text-[12px] leading-4' : 'text-[13px] leading-5' }} font-normal text-ink-muted">Required</span>
            @endif
        </label>
    @endif
    {{ $slot }}
    @if ($error)
        <p @if ($for) id="{{ $for }}-error" @endif class="flex items-start gap-1 text-[13px] leading-[18px] font-medium text-danger">
            <x-site.icon name="circle-alert" :size="16" class="mt-px" />
            <span>{{ $error }}</span>
        </p>
    @elseif ($hint)
        <p @if ($for) id="{{ $for }}-hint" @endif class="text-[13px] leading-[18px] text-ink-muted">{{ $hint }}</p>
    @endif
</div>
