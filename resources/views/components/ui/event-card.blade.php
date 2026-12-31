@props([
    'event',
    'filterValue' => null,
])

@php
    $date = \App\Support\PortalData::formatDate($event['event_date']);
    $time = \App\Support\PortalData::formatTime($event['event_date'], $event['end_time'] ?? null);
    $status = $event['status'] ?? 'akan_datang';
    $url = route('agenda-kajian.show', $event['slug']);
@endphp

<article
    data-kajian-cat="{{ $event['category_slug'] ?? $event['category'] }}"
    @if ($filterValue) x-show="category === 'semua' || category === '{{ $filterValue }}'" x-cloak @endif
    {{ $attributes->merge([
        'class' => 'kajian-item bg-light-surface border border-light-outline-variant rounded-md overflow-hidden flex flex-col justify-between h-full hover:border-light-primary transition-colors duration-state-change ease-state-change',
    ]) }}
>
    @if (! empty($event['image']))
        <a href="{{ $url }}" class="block shrink-0">
            <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}" loading="lazy" class="w-full h-44 object-cover">
        </a>
    @endif
    <div class="p-gutter-lg flex flex-col justify-between gap-gutter-md flex-1">
        <div class="flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between gap-gutter-xs">
                <x-ui.badge variant="gold">{{ $event['category'] }}</x-ui.badge>
                <span class="font-mono text-mono-sm text-light-primary tabular-nums shrink-0">{{ $date }}</span>
            </div>
            <div>
                <x-ui.badge :variant="$status" dot>
                    {{ \App\Support\PortalData::statusLabel($status) }}
                </x-ui.badge>
            </div>
            <h3 class="font-title text-title-md text-light-on-surface text-balance">
                <a href="{{ $url }}" class="hover:text-light-primary transition-colors duration-state-change">{{ $event['title'] }}</a>
            </h3>
            <div class="flex items-center gap-gutter-xs text-light-on-surface-variant min-w-0">
                <x-ui.icon name="location_on" class="text-[16px] text-light-primary shrink-0" />
                <span class="font-body text-body-sm truncate">{{ $event['location'] }}</span>
            </div>
            <div class="flex items-center gap-gutter-xs text-light-on-surface-variant min-w-0">
                <x-ui.icon name="schedule" class="text-[16px] text-light-primary shrink-0" />
                <span class="font-mono text-mono-sm tabular-nums">{{ $time }}</span>
            </div>
        </div>
        <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-xs">
            <x-ui.badge variant="emerald" class="truncate max-w-full">{{ $event['speaker'] }}</x-ui.badge>
        </footer>
    </div>
</article>
