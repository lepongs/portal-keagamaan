<x-layouts.admin title="Manajemen Pengumuman — Universitas Islam Madani" header="Manajemen Pengumuman">
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div>
            <h1 class="font-headline text-headline-md text-light-on-surface">Daftar Pengumuman</h1>
            <p class="font-body text-body-sm text-light-on-surface-variant">Total {{ $items->total() }} pengumuman terdaftar.</p>
        </div>
        <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center gap-gutter-xs bg-light-primary text-light-on-primary px-gutter-lg py-gutter-sm rounded font-label text-label-lg hover:bg-light-on-primary-container">
            <x-ui.icon name="add" class="text-[18px]" /> Tambah Pengumuman
        </a>
    </div>

    <form method="GET" action="{{ route('admin.announcements.index') }}" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-md flex flex-wrap items-end gap-gutter-sm">
        <div class="flex-1 min-w-[220px] flex flex-col gap-gutter-xs">
            <label for="announcement-q" class="font-label text-label-md text-light-on-surface">Cari Pengumuman</label>
            <input id="announcement-q" name="q" type="search" value="{{ $q }}" placeholder="Cari judul / isi..."
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
        </div>
        <x-ui.button type="submit" variant="primary" size="sm" icon="search">Cari</x-ui.button>
    </form>

    <section class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[640px]">
                <thead class="bg-light-surface-container">
                    <tr>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Judul &amp; Slug</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Status</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Tanggal</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-gutter-lg py-gutter-sm">
                                <a href="{{ route('pengumuman.show', $item->slug) }}" class="font-label text-label-md text-light-on-surface hover:text-light-primary">{{ $item->title }}</a>
                                <span class="block font-mono text-mono-sm text-light-on-surface-variant">/{{ $item->slug }}</span>
                            </td>
                            <td class="px-gutter-lg py-gutter-sm">
                                <x-ui.badge :variant="$item->is_active ? 'emerald' : 'neutral'">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</x-ui.badge>
                            </td>
                            <td class="px-gutter-lg py-gutter-sm font-mono text-mono-sm tabular-nums">{{ $item->created_at?->format('d M Y') }}</td>
                            <td class="px-gutter-lg py-gutter-sm">
                                <div class="flex items-center justify-end gap-gutter-sm">
                                    <a href="{{ route('admin.announcements.edit', $item) }}" class="font-label text-label-md text-light-primary hover:underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-label text-label-md text-error hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-gutter-lg py-gutter-lg text-center font-body text-body-sm text-light-on-surface-variant">Belum ada pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-gutter-lg py-gutter-sm border-t border-light-outline-variant">
            <x-ui.pagination :paginator="$items" />
        </div>
    </section>
</x-layouts.admin>
