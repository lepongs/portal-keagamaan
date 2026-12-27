@props([
    'item',
    'type' => 'berita',
    'url' => null,
])

@php
    $isAnnouncement = $type === 'pengumuman';
    $url = $url ?? $item['route'] ?? '#';
    $badgeVariant = $isAnnouncement ? 'gold' : 'emerald';
@endphp

<article data-info-type="{{ $type }}" {{ $attributes->merge([
    'class' => 'bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full hover:border-light-primary transition-colors duration-state-change ease-state-change',
]) }}>
    <a href="{{ $url }}" class="block overflow-hidden focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold">
        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy" class="w-full h-44 object-cover transition-transform duration-surface-enter ease-surface-enter hover:scale-[1.02]">
    </a>
    <div class="p-gutter-md flex flex-col gap-gutter-sm flex-1 justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between gap-gutter-xs">
                <x-ui.badge :variant="$badgeVariant">
                    {{ ($isAnnouncement ? 'Pengumuman' : 'Berita') }} • {{ $item['category'] }}
                </x-ui.badge>
                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums shrink-0">
                    {{ \App\Support\PortalData::formatDate($item['date']) }}
                </span>
            </div>
            <h3 class="font-title text-title-md text-light-on-surface text-balance">
                <a href="{{ $url }}" class="hover:text-light-primary transition-colors duration-state-change">{{ $item['title'] }}</a>
            </h3>
            <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $item['excerpt'] }}</p>
        </div>
        <a href="{{ $url }}" class="font-label text-label-md text-light-primary pt-gutter-xs hover:text-light-tertiary transition-colors duration-state-change">
            Baca Selengkapnya &rarr;
        </a>
    </div>
</article>
