@props([
    'variant' => 'primary',
    'icon' => null,
    'type' => 'button',
    'size' => 'md',
])

@php
    $variants = [
        'primary' => 'bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-on-primary-container focus-visible:ring-brand-gold',
        'outline' => 'bg-light-surface text-light-on-surface border border-light-outline-variant hover:border-light-primary hover:text-light-primary focus-visible:ring-brand-gold',
        'quiet' => 'bg-light-surface-container-low text-light-on-surface-variant border border-light-outline-variant hover:text-light-primary hover:border-light-primary focus-visible:ring-brand-gold',
    ];

    $sizes = [
        'sm' => 'px-gutter-md py-gutter-xs text-label-md',
        'md' => 'px-gutter-lg py-gutter-sm text-label-lg',
    ];
@endphp

<button type="{{ $type }}" {{ $attributes->merge([
    'class' => 'inline-flex items-center justify-center gap-gutter-sm rounded font-label transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 '.$sizes[$size].' '.$variants[$variant],
]) }}>
    @if ($icon)
        <x-ui.icon :name="$icon" class="text-[18px]" />
    @endif
    {{ $slot }}
</button>
