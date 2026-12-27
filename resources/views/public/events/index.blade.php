<x-layouts.public title="Agenda Kajian & Kegiatan Keagamaan — Universitas Islam Madani">
    <section class="bg-light-surface-container-low border-b border-light-outline-variant py-section-mobile lg:py-section">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                <x-ui.icon name="chevron_right" class="text-[14px]" />
                <span class="text-light-primary">Agenda Kajian</span>
            </nav>
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-tertiary uppercase">Majelis Ilmu Kampus</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-display-lg text-light-on-surface">Agenda Kajian &amp; Kegiatan Keagamaan</h1>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-2xl text-pretty">Jadwal kajian rutin, tabligh akbar, majelis dhuha, dan pengajian civitas akademika yang terbuka untuk masyarakat umum.</p>
            </div>
        </div>
    </section>

    <section x-data="agendaExplorer('semua')" class="py-section-mobile lg:py-section bg-light-background">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
            <!-- Pencarian Narasumber & Status -->
            <form method="GET" action="{{ route('agenda-kajian.index') }}"
                class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-md flex flex-col md:flex-row items-stretch md:items-end gap-gutter-sm">
                @if ($kategori !== '')
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                @endif
                <div class="flex-1 flex flex-col gap-gutter-xs min-w-0">
                    <label for="agenda-q" class="font-label text-label-md text-light-on-surface">Cari Penceramah / Tema Kajian</label>
                    <div class="relative">
                        <x-ui.icon name="search" class="absolute left-gutter-md top-1/2 -translate-y-1/2 text-light-outline text-[18px]" />
                        <input id="agenda-q" name="q" type="search" value="{{ $q }}" placeholder="Contoh: Prof. Ahmad Fauzi, Fiqih"
                            class="w-full rounded border-light-outline-variant bg-light-surface pl-10 pr-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                    </div>
                </div>
                <div class="md:w-52 flex flex-col gap-gutter-xs">
                    <label for="agenda-status" class="font-label text-label-md text-light-on-surface">Status Pelaksanaan</label>
                    <select id="agenda-status" name="status"
                        class="rounded border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                        <option value="">Semua Status</option>
                        @foreach ($statusMeta as $key => $meta)
                            <option value="{{ $key }}" @selected($status === $key)>{{ $meta['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-gutter-sm">
                    <x-ui.button type="submit" icon="search" size="sm" class="flex-1 md:flex-initial md:px-gutter-lg md:py-gutter-sm md:text-label-lg">
                        Terapkan Filter
                    </x-ui.button>
                    @if ($q !== '' || $status !== '' || $kategori !== '')
                        <a href="{{ route('agenda-kajian.index') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary whitespace-nowrap">Reset</a>
                    @endif
                </div>
            </form>

            <!-- Filter Kategori & View Toggle -->
            <div class="flex flex-wrap items-center justify-between gap-gutter-md">
                <div class="flex items-center gap-gutter-sm overflow-x-auto no-scrollbar pb-gutter-xs -mb-gutter-xs lg:flex-wrap lg:overflow-visible" role="tablist" aria-label="Filter kategori kajian">
                    <a href="{{ route('agenda-kajian.index', array_filter(['q' => $q, 'status' => $status])) }}"
                        class="shrink-0 px-gutter-md py-gutter-xs rounded-full font-label text-label-md border transition-colors duration-state-change {{ $kategori === '' ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface text-light-on-surface-variant border-light-outline-variant hover:border-light-primary' }}">
                        Semua Kajian
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('agenda-kajian.index', array_filter(['q' => $q, 'status' => $status, 'kategori' => $cat['slug']])) }}"
                            class="shrink-0 px-gutter-md py-gutter-xs rounded-full font-label text-label-md border transition-colors duration-state-change {{ $kategori === $cat['slug'] ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface text-light-on-surface-variant border-light-outline-variant hover:border-light-primary' }}">
                            {{ $cat['name'] }}
                        </a>
                    @endforeach
                </div>

                <div class="inline-flex items-center bg-light-surface border border-light-outline-variant rounded p-gutter-xs">
                    <button type="button" @click="view = 'card'"
                        :class="view === 'card' ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:text-light-on-surface'"
                        class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded font-label text-label-md transition-colors duration-state-change">
                        <x-ui.icon name="grid_view" class="text-[16px]" /> Kartu
                    </button>
                    <button type="button" @click="view = 'table'"
                        :class="view === 'table' ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:text-light-on-surface'"
                        class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded font-label text-label-md transition-colors duration-state-change">
                        <x-ui.icon name="table_rows" class="text-[16px]" /> Tabel
                    </button>
                </div>
            </div>

            <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums -mt-gutter-sm">
                Menampilkan {{ $items->total() }} agenda kajian
            </p>

            <!-- Kartu -->
            <div x-show="view === 'card'" x-cloak class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($items as $event)
                    <x-ui.event-card :event="$event" />
                @empty
                    <div class="col-span-full bg-light-surface border border-light-outline-variant rounded-md p-gutter-xl text-center flex flex-col gap-gutter-sm items-center">
                        <x-ui.icon name="event_busy" class="text-[32px] text-light-outline" />
                        <p class="font-title text-title-md text-light-on-surface">Tidak ada agenda yang sesuai</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Ubah kata kunci atau kategori untuk melihat jadwal lainnya.</p>
                    </div>
                @endforelse
            </div>

            <!-- Tabel -->
            <div x-show="view === 'table'" x-cloak class="w-full overflow-x-auto bg-light-surface border border-light-outline-variant rounded-md">
                <table class="w-full text-left border-collapse min-w-[760px]">
                    <thead class="bg-light-surface-container border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-md"><span class="font-label text-label-md text-light-on-surface-variant uppercase">Tema Kajian</span></th>
                            <th scope="col" class="px-gutter-lg py-gutter-md"><span class="font-label text-label-md text-light-on-surface-variant uppercase">Penceramah</span></th>
                            <th scope="col" class="px-gutter-lg py-gutter-md"><span class="font-label text-label-md text-light-on-surface-variant uppercase">Status</span></th>
                            <th scope="col" class="px-gutter-lg py-gutter-md"><span class="font-label text-label-md text-light-on-surface-variant uppercase">Lokasi</span></th>
                            <th scope="col" class="px-gutter-lg py-gutter-md"><span class="font-label text-label-md text-light-on-surface-variant uppercase">Tanggal &amp; Waktu</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($items as $event)
                            <x-ui.event-row :event="$event" />
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-ui.pagination :paginator="$items" />
        </div>
    </section>
</x-layouts.public>
