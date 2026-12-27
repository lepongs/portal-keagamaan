@props([
    'variant' => 'gold',
    'dot' => false,
])

@php
    $variants = [
        'gold' => ['bg-gold-soft text-on-gold-soft', 'bg-brand-gold'],
        'emerald' => ['bg-light-primary-container text-light-on-primary-container', 'bg-light-primary'],
        'neutral' => ['bg-light-surface-container text-light-on-surface-variant', 'bg-light-outline'],
        'akan_datang' => ['bg-light-primary-container text-light-on-primary-container', 'bg-light-primary'],
        'berlangsung' => ['bg-gold-soft text-on-gold-soft', 'bg-brand-gold'],
        'selesai' => ['bg-light-surface-container text-light-on-surface-variant', 'bg-light-outline'],
    ];

    [$classes, $dotClass] = $variants[$variant] ?? $variants['neutral'];
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center gap-gutter-xs font-label text-label-sm px-gutter-sm py-gutter-xs rounded-full leading-none '.$classes,
]) }}>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $dotClass }}"></span>
    @endif
    {{ $slot }}
</span>
