<x-layouts.admin title="Manajemen Agenda Kajian — Universitas Islam Madani" header="Manajemen Agenda Kajian">
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div>
            <h1 class="font-headline text-headline-md text-light-on-surface">Daftar Agenda Kajian</h1>
            <p class="font-body text-body-sm text-light-on-surface-variant">Total {{ $items->total() }} agenda kajian terdaftar.</p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-gutter-xs bg-light-primary text-light-on-primary px-gutter-lg py-gutter-sm rounded font-label text-label-lg hover:bg-light-on-primary-container">
            <x-ui.icon name="add" class="text-[18px]" /> Tambah Agenda Kajian
        </a>
    </div>

    <form method="GET" action="{{ route('admin.events.index') }}" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-md grid grid-cols-1 md:grid-cols-4 items-end gap-gutter-sm">
        <div class="flex flex-col gap-gutter-xs md:col-span-2">
            <label for="event-q" class="font-label text-label-md text-light-on-surface">Cari Judul / Penceramah / Lokasi</label>
            <input id="event-q" name="q" type="search" value="{{ $q }}" placeholder="Cari agenda..."
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
        </div>
        <div class="flex flex-col gap-gutter-xs">
            <label for="event-kategori" class="font-label text-label-md text-light-on-surface">Kategori</label>
            <select id="event-kategori" name="kategori" class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected($kategori === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex flex-col gap-gutter-xs">
            <label for="event-status" class="font-label text-label-md text-light-on-surface">Status</label>
            <select id="event-status" name="status" class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
                <option value="">Semua Status</option>
                @foreach ($statuses as $key => $meta)
                    <option value="{{ $key }}" @selected($status === $key)>{{ $meta['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-4 flex items-center gap-gutter-md">
            <x-ui.button type="submit" variant="primary" size="sm" icon="search">Terapkan Filter</x-ui.button>
            @if ($q !== '' || $kategori !== '' || $status !== '')
                <a href="{{ route('admin.events.index') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary">Reset</a>
            @endif
        </div>
    </form>

    <section class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[780px]">
                <thead class="bg-light-surface-container">
                    <tr>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Judul &amp; Slug</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Penceramah</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Tanggal</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Kategori</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Status</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-gutter-lg py-gutter-sm">
                                <a href="{{ route('agenda-kajian.show', $item->slug) }}" class="font-label text-label-md text-light-on-surface hover:text-light-primary">{{ $item->title }}</a>
                                <span class="block font-mono text-mono-sm text-light-on-surface-variant">/{{ $item->slug }}</span>
                            </td>
                            <td class="px-gutter-lg py-gutter-sm font-body text-body-sm text-light-on-surface-variant">{{ $item->speaker }}</td>
                            <td class="px-gutter-lg py-gutter-sm font-mono text-mono-sm tabular-nums">{{ \App\Support\PortalData::formatDate($item->event_date) }}</td>
                            <td class="px-gutter-lg py-gutter-sm"><x-ui.badge variant="gold">{{ $item->category }}</x-ui.badge></td>
                            <td class="px-gutter-lg py-gutter-sm">
                                <x-ui.badge :variant="$item->status" dot>{{ \App\Support\PortalData::statusLabel($item->status) }}</x-ui.badge>
                            </td>
                            <td class="px-gutter-lg py-gutter-sm">
                                <div class="flex items-center justify-end gap-gutter-sm">
                                    <a href="{{ route('admin.events.edit', $item) }}" class="font-label text-label-md text-light-primary hover:underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.events.destroy', $item) }}" onsubmit="return confirm('Hapus agenda kajian ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-label text-label-md text-error hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-gutter-lg py-gutter-lg text-center font-body text-body-sm text-light-on-surface-variant">Belum ada agenda kajian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-gutter-lg py-gutter-sm border-t border-light-outline-variant">
            <x-ui.pagination :paginator="$items" />
        </div>
    </section>
</x-layouts.admin>
