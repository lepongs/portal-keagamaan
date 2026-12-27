<x-layouts.admin title="Manajemen Berita — Universitas Islam Madani" header="Manajemen Berita">
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div>
            <h1 class="font-headline text-headline-md text-light-on-surface">Daftar Berita</h1>
            <p class="font-body text-body-sm text-light-on-surface-variant">Total {{ $items->total() }} berita terdaftar.</p>
        </div>
        <a href="{{ route('admin.news.create') }}" class="inline-flex items-center gap-gutter-xs bg-light-primary text-light-on-primary px-gutter-lg py-gutter-sm rounded font-label text-label-lg hover:bg-light-on-primary-container">
            <x-ui.icon name="add" class="text-[18px]" /> Tambah Berita
        </a>
    </div>

    <form method="GET" action="{{ route('admin.news.index') }}" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-md flex flex-wrap items-end gap-gutter-sm">
        <div class="flex-1 min-w-[220px] flex flex-col gap-gutter-xs">
            <label for="news-q" class="font-label text-label-md text-light-on-surface">Cari Judul / Isi</label>
            <input id="news-q" name="q" type="search" value="{{ $q }}" placeholder="Cari berita..."
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
        </div>
        <x-ui.button type="submit" variant="primary" size="sm" icon="search">Cari</x-ui.button>
        @if ($q !== '')
            <a href="{{ route('admin.news.index') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary py-gutter-sm">Reset</a>
        @endif
    </form>

    <section class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead class="bg-light-surface-container">
                    <tr>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Judul &amp; Slug</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Kategori</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Penulis</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant">Tanggal</th>
                        <th class="px-gutter-lg py-gutter-sm font-label text-label-md uppercase text-light-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-gutter-lg py-gutter-sm">
                                <a href="{{ route('berita.show', $item->slug) }}" class="font-label text-label-md text-light-on-surface hover:text-light-primary">{{ $item->title }}</a>
                                <span class="block font-mono text-mono-sm text-light-on-surface-variant">/{{ $item->slug }}</span>
                            </td>
                            <td class="px-gutter-lg py-gutter-sm"><x-ui.badge variant="emerald">{{ $item->category?->name ?? '-' }}</x-ui.badge></td>
                            <td class="px-gutter-lg py-gutter-sm font-body text-body-sm text-light-on-surface-variant">{{ $item->author?->name ?? '-' }}</td>
                            <td class="px-gutter-lg py-gutter-sm font-mono text-mono-sm tabular-nums">{{ $item->created_at?->format('d M Y') }}</td>
                            <td class="px-gutter-lg py-gutter-sm">
                                <div class="flex items-center justify-end gap-gutter-sm">
                                    <a href="{{ route('admin.news.edit', $item) }}" class="font-label text-label-md text-light-primary hover:underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-label text-label-md text-error hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-gutter-lg py-gutter-lg text-center font-body text-body-sm text-light-on-surface-variant">Belum ada berita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-gutter-lg py-gutter-sm border-t border-light-outline-variant">
            <x-ui.pagination :paginator="$items" />
        </div>
    </section>
</x-layouts.admin>
