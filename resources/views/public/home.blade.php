<x-layouts.public title="Beranda Publik — Universitas Islam Madani">
    <!-- Banner Hero: Slide Foto Kegiatan Kampus + Sambutan Rektor -->
    <section id="beranda" x-data="heroSlider(@js($heroSlides))" class="bg-light-surface-container-low border-b border-light-outline-variant py-section-mobile lg:py-section">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-stretch">
            <!-- Slide Foto Kegiatan Kampus (8 kolom) -->
            <div class="lg:col-span-8 relative rounded-lg overflow-hidden border border-light-outline-variant bg-light-on-surface min-h-[300px] lg:min-h-[460px] flex flex-col justify-end">
                <template x-for="(slide, index) in slides" :key="index">
                    <img
                        x-show="index === current"
                        x-cloak
                        :src="slide.image"
                        :alt="slide.alt"
                        class="absolute inset-0 w-full h-full object-cover transition-opacity duration-surface-enter ease-surface-enter">
                </template>
                <div class="absolute inset-0 bg-gradient-to-t from-light-on-background/95 via-light-on-background/80 to-light-on-background/30"></div>

                <div class="relative z-10 p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-sm lg:gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <x-ui.badge variant="gold">Sorotan Kampus</x-ui.badge>
                        <span x-text="counter" class="font-mono text-mono-sm text-light-on-primary tabular-nums">01 / 02</span>
                    </div>
                    <h1 x-text="active.title" class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance max-w-2xl">
                        Memadukan Kedalaman Tradisi Islam &amp; Inovasi Sains Modern
                    </h1>
                    <p x-text="active.description" class="font-body text-body-sm lg:text-body-lg text-light-on-primary/90 max-w-xl text-pretty"></p>
                    <div class="flex flex-wrap items-center justify-between gap-gutter-md pt-gutter-xs">
                        <a href="{{ route('agenda-kajian.index') }}" class="inline-flex items-center gap-gutter-xs bg-light-primary text-light-on-primary px-gutter-lg py-gutter-sm rounded border border-brand-gold hover:bg-light-on-primary-container transition-colors duration-state-change ease-state-change">
                            <span class="font-label text-label-lg">Jelajahi Agenda Kajian</span>
                        </a>
                        <div class="flex items-center gap-gutter-xs">
                            <button type="button" @click="prev()" aria-label="Slide sebelumnya" class="hidden sm:inline-flex w-10 h-10 rounded-full bg-light-surface/90 text-light-on-surface items-center justify-center hover:bg-light-surface transition-colors duration-state-change">
                                <x-ui.icon name="chevron_left" class="text-[20px]" />
                            </button>
                            <button type="button" @click="next()" aria-label="Slide berikutnya" class="w-10 h-10 rounded-full bg-light-surface/90 text-light-on-surface flex items-center justify-center hover:bg-light-surface transition-colors duration-state-change">
                                <x-ui.icon name="chevron_right" class="text-[20px]" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kutipan & Sambutan Rektor (4 kolom) -->
            <aside id="profil" class="lg:col-span-4 bg-light-surface border border-light-outline-variant rounded-lg overflow-hidden flex flex-col justify-between">
                <div class="bg-light-primary text-light-on-primary p-gutter-md lg:p-gutter-lg flex items-center gap-gutter-md border-b-2 border-brand-gold">
                    <img src="{{ $rector['portrait'] }}" alt="{{ $rector['name'] }}" class="w-16 h-16 lg:w-20 lg:h-20 rounded-md object-cover border-2 border-brand-gold shrink-0">
                    <div class="flex flex-col gap-gutter-xs min-w-0">
                        <x-ui.badge variant="gold" class="self-start">Profil &amp; Sambutan</x-ui.badge>
                        <span class="font-title text-title-md text-light-on-primary leading-snug">{{ $rector['name'] }}</span>
                        <span class="font-body text-body-sm text-light-primary-container">{{ $rector['title'] }}</span>
                    </div>
                </div>

                <div class="p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md flex-1 justify-between">
                    <div class="flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between">
                            <span class="font-label text-label-md text-light-tertiary uppercase">Amanat Rektor</span>
                            <x-ui.icon name="format_quote" class="text-brand-gold text-[22px]" />
                        </div>
                        <blockquote class="font-headline text-headline-md text-light-on-surface italic text-pretty">
                            &ldquo;{{ $rector['quote'] }}&rdquo;
                        </blockquote>
                        <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $rector['bio'] }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-gutter-sm pt-gutter-md border-t border-light-outline-variant text-center">
                        @foreach ($stats as $stat)
                            <div class="flex flex-col @if (!$loop->first && !$loop->last) border-x border-light-outline-variant @endif">
                                <span class="font-headline text-headline-sm {{ $loop->last ? 'text-light-tertiary' : 'text-light-primary' }} tabular-nums">{{ $stat['value'] }}</span>
                                <span class="font-label text-label-sm text-light-on-surface-variant">{{ $stat['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <!-- Berita & Pengumuman Terkini -->
    <section id="berita" class="py-section-mobile lg:py-section bg-light-background">
        <span id="pengumuman" class="sr-only"></span>
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
            <x-ui.section-heading eyebrow="Kabar & Informasi Resmi" title="Berita & Pengumuman Terkini">
                <x-slot:action>
                    <div class="inline-flex items-center gap-gutter-xs bg-light-surface-container-low border border-light-outline-variant rounded-full p-gutter-xs">
                        @foreach (['semua' => 'Semua', 'berita' => 'Berita', 'pengumuman' => 'Pengumuman'] as $key => $label)
                            <a href="{{ route('home', ['tipe' => $key]) }}"
                                class="px-gutter-md py-gutter-xs rounded-full font-label text-label-md transition-colors duration-state-change {{ $tipe === $key ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                    <a href="{{ route('berita.index') }}" class="font-label text-label-lg text-light-primary hover:text-light-tertiary transition-colors duration-state-change">
                        Semua Informasi &rarr;
                    </a>
                </x-slot:action>
            </x-ui.section-heading>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($info as $item)
                    <x-ui.info-card :item="$item" :type="$item['tipe']" />
                @empty
                    <p class="col-span-full font-body text-body-md text-light-on-surface-variant">Belum ada informasi pada kategori ini.</p>
                @endforelse
            </div>

            <x-ui.pagination :paginator="$info" />
        </div>
    </section>

    <!-- Modul Khusus: Agenda Kajian Keagamaan -->
    <section id="agenda-kajian" x-data="agendaExplorer(@js($eventCategoryCounts))" class="py-section-mobile lg:py-section bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
            <x-ui.section-heading
                eyebrow="Majelis Ilmu Kampus"
                eyebrow-class="text-light-tertiary"
                title="Agenda Kajian Keagamaan"
                description="Jadwal kajian rutin civitas akademika dan masyarakat umum di lingkungan Universitas Islam Madani.">
                <x-slot:action>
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
                </x-slot:action>
            </x-ui.section-heading>

            <!-- Filter Kategori Kajian -->
            <div class="flex flex-wrap items-center justify-between gap-gutter-md">
                <div class="flex items-center gap-gutter-sm overflow-x-auto no-scrollbar pb-gutter-xs -mb-gutter-xs lg:flex-wrap lg:overflow-visible" role="tablist" aria-label="Filter kategori kajian">
                    <button type="button" @click="category = 'semua'"
                        :class="category === 'semua' ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface text-light-on-surface-variant border-light-outline-variant hover:border-light-primary'"
                        class="shrink-0 px-gutter-md py-gutter-xs rounded-full font-label text-label-md border transition-colors duration-state-change">
                        Semua Kajian
                    </button>
                    @foreach ($eventCategories as $cat)
                        <button type="button" @click="category = '{{ $cat['slug'] }}'"
                            :class="category === '{{ $cat['slug'] }}' ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface text-light-on-surface-variant border-light-outline-variant hover:border-light-primary'"
                            class="shrink-0 px-gutter-md py-gutter-xs rounded-full font-label text-label-md border transition-colors duration-state-change">
                            {{ $cat['name'] }}
                        </button>
                    @endforeach
                </div>
                <span x-text="'Menampilkan ' + visibleCount + ' agenda terdekat'"
                    class="font-body text-body-sm text-light-on-surface-variant tabular-nums">Menampilkan {{ $events->count() }} agenda terdekat</span>
            </div>

            <!-- Tampilan Kartu Kajian -->
            <div x-show="view === 'card'" x-cloak class="flex flex-col gap-gutter-lg">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                    @foreach ($events as $event)
                        <x-ui.event-card :event="$event" :filter-value="$event['category_slug']" />
                    @endforeach
                </div>
                <div x-show="visibleCount === 0" x-cloak class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg text-center flex flex-col items-center gap-gutter-xs">
                    <x-ui.icon name="event_busy" class="text-[28px] text-light-outline" />
                    <p class="font-title text-title-md text-light-on-surface">Belum ada agenda terdekat pada kategori ini</p>
                    <a :href="'/agenda-kajian?kategori=' + category" class="font-label text-label-md text-light-primary hover:text-light-tertiary">
                        Lihat Jadwal Lengkap &rarr;
                    </a>
                </div>
            </div>

            <!-- Tampilan Tabel Kajian -->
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
                        @foreach ($events as $event)
                            <x-ui.event-row :event="$event" :filter-value="$event['category_slug']" />
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end">
                <a href="{{ route('agenda-kajian.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-tertiary transition-colors duration-state-change">
                    Lihat Semua Agenda &rarr;
                </a>
            </div>
        </div>
    </section>

    <!-- Profil Kampus: Visi-Misi, Program Studi & Fasilitas -->
    <section id="profil-kampus" class="py-section-mobile lg:py-section bg-light-background">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
            <x-ui.section-heading eyebrow="Tentang Kampus" title="Profil Universitas Islam Madani">
                <x-slot:action>
                    <a href="{{ route('profil.index') }}" class="font-label text-label-lg text-light-primary hover:text-light-tertiary transition-colors duration-state-change">
                        Profil Lengkap &rarr;
                    </a>
                </x-slot:action>
            </x-ui.section-heading>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
                <div class="lg:col-span-6 bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                        <x-ui.icon name="account_balance" class="text-light-primary text-[22px]" />
                        <h3 class="font-title text-title-md text-light-on-surface">Visi &amp; Misi Keagamaan</h3>
                    </div>
                    <div>
                        <span class="font-label text-label-md text-light-tertiary uppercase">Visi</span>
                        <p class="font-headline text-headline-sm text-light-on-surface italic mt-gutter-xs">{{ $profilePreview['vision'] }}</p>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-tertiary uppercase">Misi</span>
                        <ul class="flex flex-col gap-gutter-xs">
                            @foreach ($profilePreview['missions'] as $mission)
                                <li class="flex items-start gap-gutter-sm font-body text-body-sm text-light-on-surface-variant">
                                    <x-ui.icon name="check_circle" class="text-light-primary text-[16px] mt-0.5 shrink-0" />
                                    <span>{{ $mission }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                    <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                        <div class="flex items-center gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                            <x-ui.icon name="school" class="text-light-primary text-[22px]" />
                            <h3 class="font-title text-title-md text-light-on-surface">Program Studi</h3>
                        </div>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
                            @foreach ($profilePreview['programs'] as $program)
                                <li class="flex items-start gap-gutter-sm bg-light-surface border border-light-outline-variant rounded p-gutter-sm min-w-0">
                                    <x-ui.badge variant="emerald">{{ $program['degree'] }}</x-ui.badge>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-label text-label-md text-light-on-surface leading-snug">{{ $program['name'] }}</span>
                                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $program['faculty'] }}</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                        <div class="flex items-center gap-gutter-sm border-b border-light-outline-variant pb-gutter-sm">
                            <x-ui.icon name="apartment" class="text-light-primary text-[22px]" />
                            <h3 class="font-title text-title-md text-light-on-surface">Fasilitas Kampus</h3>
                        </div>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
                            @foreach ($profilePreview['facilities'] as $facility)
                                <li class="flex items-start gap-gutter-sm">
                                    <x-ui.icon :name="$facility['icon']" class="text-light-primary text-[18px] mt-0.5 shrink-0" />
                                    <div class="flex flex-col">
                                        <span class="font-label text-label-md text-light-on-surface">{{ $facility['name'] }}</span>
                                        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $facility['description'] }}</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
