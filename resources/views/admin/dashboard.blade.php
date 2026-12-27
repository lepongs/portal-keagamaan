<x-layouts.admin title="Dashboard — Universitas Islam Madani" header="Ringkasan Dashboard">
    <div class="flex flex-col gap-gutter-md">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Selamat datang, {{ auth()->user()?->name }}</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Kelola berita, pengumuman, agenda kajian, dan akun portal Universitas Islam Madani.</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md">
        @foreach ([
            ['label' => 'Berita', 'value' => $counts['news'], 'route' => route('admin.news.index'), 'icon' => 'article'],
            ['label' => 'Pengumuman', 'value' => $counts['announcements'], 'route' => route('admin.announcements.index'), 'icon' => 'campaign'],
            ['label' => 'Agenda Kajian', 'value' => $counts['events'], 'route' => route('admin.events.index'), 'icon' => 'event'],
            ['label' => 'Pengguna', 'value' => $counts['users'], 'route' => auth()->user()?->isAdmin() ? route('admin.users.index') : route('admin.dashboard'), 'icon' => 'group'],
        ] as $card)
            <a href="{{ $card['route'] }}" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm hover:border-light-primary transition-colors">
                <div class="flex items-center justify-between">
                    <span class="font-label text-label-md text-light-on-surface-variant uppercase">{{ $card['label'] }}</span>
                    <x-ui.icon :name="$card['icon']" class="text-light-primary text-[20px]" />
                </div>
                <span class="font-headline text-display-lg-mobile text-light-primary tabular-nums">{{ $card['value'] }}</span>
            </a>
        @endforeach
    </div>

    <section class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
        <div class="px-gutter-lg py-gutter-md border-b border-light-outline-variant flex items-center justify-between">
            <h2 class="font-title text-title-md text-light-on-surface">Agenda Kajian Terdekat</h2>
            <a href="{{ route('admin.events.index') }}" class="font-label text-label-md text-light-primary hover:underline">Kelola Agenda &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[640px]">
                <thead class="bg-light-surface-container">
                    <tr>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Judul</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Penceramah</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Tanggal</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($events as $event)
                        <tr>
                            <td class="px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface">{{ $event->title }}</td>
                            <td class="px-gutter-lg py-gutter-sm font-body text-body-sm text-light-on-surface-variant">{{ $event->speaker }}</td>
                            <td class="px-gutter-lg py-gutter-sm font-mono text-mono-sm tabular-nums">{{ \App\Support\PortalData::formatDate($event->event_date) }}</td>
                            <td class="px-gutter-lg py-gutter-sm">
                                <x-ui.badge :variant="$event->status" dot>{{ \App\Support\PortalData::statusLabel($event->status) }}</x-ui.badge>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-gutter-lg py-gutter-lg text-center font-body text-body-sm text-light-on-surface-variant">Belum ada agenda kajian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-gutter-lg py-gutter-sm border-t border-light-outline-variant">
            <x-ui.pagination :paginator="$events" />
        </div>
    </section>
</x-layouts.admin>
