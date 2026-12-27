<x-layouts.public title="Berita Terkini — Universitas Islam Madani">
    <section class="bg-light-surface-container-low border-b border-light-outline-variant py-section-mobile lg:py-section">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                <x-ui.icon name="chevron_right" class="text-[14px]" />
                <span class="text-light-primary">Berita</span>
            </nav>
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-primary uppercase">Kabar Akademik &amp; Keagamaan</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Berita Terkini</h1>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-2xl text-pretty">Liputan resmi kegiatan akademik, riset, pengabdian, dan kehidupan civitas Universitas Islam Madani.</p>
            </div>
        </div>
    </section>

    <section class="py-section-mobile lg:py-section bg-light-background">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-center gap-gutter-sm" role="navigation" aria-label="Filter kategori berita">
                <a href="{{ route('berita.index') }}"
                    class="px-gutter-md py-gutter-xs rounded-full font-label text-label-md border transition-colors duration-state-change {{ $kategori === '' ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface text-light-on-surface-variant border-light-outline-variant hover:border-light-primary' }}">
                    Semua Berita
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('berita.index', ['kategori' => $category]) }}"
                        class="px-gutter-md py-gutter-xs rounded-full font-label text-label-md border transition-colors duration-state-change {{ $kategori === $category ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface text-light-on-surface-variant border-light-outline-variant hover:border-light-primary' }}">
                        {{ $category }}
                    </a>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($items as $item)
                    <x-ui.info-card :item="$item" type="berita" :url="route('berita.show', $item['slug'])" />
                @empty
                    <p class="col-span-full font-body text-body-md text-light-on-surface-variant">Belum ada berita pada kategori ini.</p>
                @endforelse
            </div>

            <x-ui.pagination :paginator="$items" />
        </div>
    </section>
</x-layouts.public>
