<x-layouts.public title="{{ $item['title'] }} — Universitas Islam Madani">
    <article class="bg-light-background py-section-mobile lg:py-section">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                <x-ui.icon name="chevron_right" class="text-[14px]" />
                <a href="{{ route('berita.index') }}" class="hover:text-light-primary">Berita</a>
                <x-ui.icon name="chevron_right" class="text-[14px]" />
                <span class="text-light-primary truncate max-w-[220px]">{{ $item['title'] }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-sm">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <x-ui.badge variant="emerald">Berita • {{ $item['category'] }}</x-ui.badge>
                            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ \App\Support\PortalData::formatDate($item['date'], true) }}</span>
                        </div>
                        <h1 class="font-headline text-headline-lg-mobile lg:text-display-lg text-light-on-surface text-balance">{{ $item['title'] }}</h1>
                        <p class="font-body text-body-md text-light-on-surface-variant">Oleh {{ $item['author'] }}</p>
                    </div>

                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-full h-56 sm:h-72 lg:h-96 object-cover rounded-lg border border-light-outline-variant">

                    <div class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                        <p class="font-body text-body-lg text-light-on-surface leading-relaxed">{{ $item['excerpt'] }}</p>
                        @foreach (explode("\n\n", $item['content']) as $paragraph)
                            <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant leading-relaxed">{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-tertiary">
                        <x-ui.icon name="arrow_back" class="text-[18px]" /> Kembali ke Daftar Berita
                    </a>
                </div>

                <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
                    <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
                        <h2 class="font-title text-title-md text-light-on-surface">Berita Lainnya</h2>
                        <a href="{{ route('berita.index') }}" class="font-label text-label-md text-light-primary hover:text-light-tertiary">Semua &rarr;</a>
                    </div>
                    @foreach ($related as $relatedItem)
                        <a href="{{ route('berita.show', $relatedItem['slug']) }}" class="group flex gap-gutter-sm bg-light-surface border border-light-outline-variant rounded-md p-gutter-sm hover:border-light-primary transition-colors duration-state-change">
                            <img src="{{ $relatedItem['image'] }}" alt="{{ $relatedItem['title'] }}" loading="lazy" class="w-20 h-20 rounded object-cover shrink-0">
                            <div class="flex flex-col gap-gutter-xs min-w-0">
                                <span class="font-mono text-mono-sm text-light-primary tabular-nums">{{ \App\Support\PortalData::formatDate($relatedItem['date']) }}</span>
                                <span class="font-label text-label-md text-light-on-surface group-hover:text-light-primary line-clamp-2">{{ $relatedItem['title'] }}</span>
                            </div>
                        </a>
                    @endforeach
                </aside>
            </div>
        </div>
    </article>
</x-layouts.public>
