@php
    $status = $item['status'] ?? 'akan_datang';
@endphp

<x-layouts.public title="{{ $item['title'] }} — Agenda Kajian UIM">
    <section class="bg-light-background py-section-mobile lg:py-section">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                <x-ui.icon name="chevron_right" class="text-[14px]" />
                <a href="{{ route('agenda-kajian.index') }}" class="hover:text-light-primary">Agenda Kajian</a>
                <x-ui.icon name="chevron_right" class="text-[14px]" />
                <span class="text-light-primary truncate max-w-[220px]">{{ $item['title'] }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                    @if (! empty($item['image']))
                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-full h-56 sm:h-72 lg:h-96 object-cover rounded-lg border border-light-outline-variant">
                    @endif

                    <div class="bg-light-surface border border-light-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <x-ui.badge variant="gold">{{ $item['category'] }}</x-ui.badge>
                            <x-ui.badge :variant="$status" dot>{{ \App\Support\PortalData::statusLabel($status) }}</x-ui.badge>
                        </div>
                        <h1 class="font-headline text-headline-lg-mobile lg:text-display-lg text-light-on-surface text-balance">{{ $item['title'] }}</h1>
                        <p class="font-body text-body-lg text-light-on-surface-variant leading-relaxed text-pretty">{{ $item['description'] }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-sm">
                            <x-ui.icon name="person" class="text-light-primary text-[22px] shrink-0" />
                            <div class="flex flex-col gap-gutter-xs min-w-0">
                                <span class="font-label text-label-md text-light-tertiary uppercase">Penceramah / Narasumber</span>
                                <span class="font-title text-title-md text-light-on-surface">{{ $item['speaker'] }}</span>
                            </div>
                        </div>
                        <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-sm">
                            <x-ui.icon name="location_on" class="text-light-primary text-[22px] shrink-0" />
                            <div class="flex flex-col gap-gutter-xs min-w-0">
                                <span class="font-label text-label-md text-light-tertiary uppercase">Lokasi / Ruangan</span>
                                <span class="font-title text-title-md text-light-on-surface">{{ $item['location'] }}</span>
                            </div>
                        </div>
                        <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-sm">
                            <x-ui.icon name="calendar_today" class="text-light-primary text-[22px] shrink-0" />
                            <div class="flex flex-col gap-gutter-xs min-w-0">
                                <span class="font-label text-label-md text-light-tertiary uppercase">Tanggal</span>
                                <span class="font-mono text-mono-sm text-light-on-surface tabular-nums">{{ \App\Support\PortalData::formatDate($item['event_date'], true) }}</span>
                            </div>
                        </div>
                        <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-sm">
                            <x-ui.icon name="schedule" class="text-light-primary text-[22px] shrink-0" />
                            <div class="flex flex-col gap-gutter-xs min-w-0">
                                <span class="font-label text-label-md text-light-tertiary uppercase">Waktu Pelaksanaan</span>
                                <span class="font-mono text-mono-sm text-light-on-surface tabular-nums">
                                    {{ \App\Support\PortalData::formatTime($item['event_date'], $item['end_time'] ?? null) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('agenda-kajian.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-tertiary">
                        <x-ui.icon name="arrow_back" class="text-[18px]" /> Kembali ke Agenda Kajian
                    </a>
                </div>

                <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
                    <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
                        <h2 class="font-title text-title-md text-light-on-surface">Agenda Lainnya</h2>
                        <a href="{{ route('agenda-kajian.index') }}" class="font-label text-label-md text-light-primary hover:text-light-tertiary">Semua &rarr;</a>
                    </div>
                    @foreach ($related as $relatedEvent)
                        <a href="{{ route('agenda-kajian.show', $relatedEvent['slug']) }}" class="group flex flex-col gap-gutter-xs bg-light-surface border border-light-outline-variant rounded-md p-gutter-md hover:border-light-primary transition-colors duration-state-change">
                            <div class="flex items-center justify-between gap-gutter-xs">
                                <x-ui.badge variant="gold">{{ $relatedEvent['category'] }}</x-ui.badge>
                                <span class="font-mono text-mono-sm text-light-primary tabular-nums">{{ \App\Support\PortalData::formatDate($relatedEvent['event_date']) }}</span>
                            </div>
                            <span class="font-label text-label-md text-light-on-surface group-hover:text-light-primary">{{ $relatedEvent['title'] }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $relatedEvent['speaker'] }}</span>
                        </a>
                    @endforeach
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
