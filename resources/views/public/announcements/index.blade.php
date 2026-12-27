<x-layouts.public title="Pengumuman — Universitas Islam Madani">
    <section class="bg-light-surface-container-low border-b border-light-outline-variant py-section-mobile lg:py-section">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                <x-ui.icon name="chevron_right" class="text-[14px]" />
                <span class="text-light-primary">Pengumuman</span>
            </nav>
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-tertiary uppercase">Informasi Resmi Kampus</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Pengumuman</h1>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-2xl text-pretty">Pemberitahuan akademik, beasiswa, admisi, dan kegiatan resmi Universitas Islam Madani.</p>
            </div>
        </div>
    </section>

    <section class="py-section-mobile lg:py-section bg-light-background">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($items as $item)
                    <x-ui.info-card :item="$item" type="pengumuman" :url="route('pengumuman.show', $item['slug'])" />
                @empty
                    <p class="col-span-full font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman aktif.</p>
                @endforelse
            </div>

            <x-ui.pagination :paginator="$items" />
        </div>
    </section>
</x-layouts.public>
