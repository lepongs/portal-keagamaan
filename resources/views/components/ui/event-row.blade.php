@props([
    'event',
    'filterValue' => null,
])

@php
    $status = $event['status'] ?? 'akan_datang';
    $url = route('agenda-kajian.show', $event['slug']);
@endphp

<tr
    data-kajian-cat="{{ $event['category_slug'] ?? $event['category'] }}"
    @if ($filterValue) x-show="category === 'semua' || category === '{{ $filterValue }}'" x-cloak @endif
    {{ $attributes->merge(['class' => 'kajian-row hover:bg-light-surface-container-low transition-colors duration-state-change']) }}
>
    <td class="px-gutter-lg py-gutter-md min-w-[240px]">
        <div class="flex flex-col gap-gutter-xs">
            <a href="{{ $url }}" class="font-title text-title-md text-light-on-surface hover:text-light-primary transition-colors duration-state-change">{{ $event['title'] }}</a>
            <x-ui.badge variant="gold" class="self-start">{{ $event['category'] }}</x-ui.badge>
        </div>
    </td>
    <td class="px-gutter-lg py-gutter-md min-w-[180px]">
        <x-ui.badge variant="emerald">{{ $event['speaker'] }}</x-ui.badge>
    </td>
    <td class="px-gutter-lg py-gutter-md min-w-[120px]">
        <x-ui.badge :variant="$status" dot>{{ \App\Support\PortalData::statusLabel($status) }}</x-ui.badge>
    </td>
    <td class="px-gutter-lg py-gutter-md min-w-[180px]">
        <span class="font-body text-body-md text-light-on-surface-variant">{{ $event['location'] }}</span>
    </td>
    <td class="px-gutter-lg py-gutter-md min-w-[190px]">
        <span class="font-mono text-mono-sm text-light-on-surface tabular-nums">
            {{ \App\Support\PortalData::formatDate($event['event_date']) }} • {{ \App\Support\PortalData::formatTime($event['event_date']) }}
        </span>
    </td>
</tr>
