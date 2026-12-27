<x-layouts.public title="Profil Kampus — Universitas Islam Madani">
    <section class="bg-light-surface-container-low border-b border-light-outline-variant py-section-mobile lg:py-section">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-md">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                <x-ui.icon name="chevron_right" class="text-[14px]" />
                <span class="text-light-primary">Profil</span>
            </nav>
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-tertiary uppercase">Tentang Universitas</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-display-lg text-light-on-surface">Profil Universitas Islam Madani</h1>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-2xl text-pretty">Berilmu, Berakhlak, Berkemajuan — perguruan tinggi keagamaan yang memadukan khazanah turats dengan sains modern sejak 1998.</p>
            </div>
        </div>
    </section>

    <!-- Sambutan Rektor -->
    <section class="py-section-mobile lg:py-section bg-light-background">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin">
            <div class="bg-light-primary text-light-on-primary rounded-lg overflow-hidden border border-brand-gold grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-4 bg-light-on-primary-container/40 p-gutter-lg lg:p-gutter-xl flex items-center gap-gutter-md border-b-2 lg:border-b-0 lg:border-r-2 border-brand-gold">
                    <img src="{{ $rector['portrait'] }}" alt="{{ $rector['name'] }}" class="w-20 h-20 lg:w-28 lg:h-28 rounded-md object-cover border-2 border-brand-gold shrink-0">
                    <div class="flex flex-col gap-gutter-xs min-w-0">
                        <x-ui.badge variant="gold" class="self-start">Sambutan Pimpinan</x-ui.badge>
                        <span class="font-title text-title-md text-light-on-surface">{{ $rector['name'] }}</span>
                        <span class="font-body text-body-sm text-light-primary-container">{{ $rector['title'] }}</span>
                    </div>
                </div>
                <div class="lg:col-span-8 p-gutter-lg lg:p-gutter-xl flex flex-col justify-center gap-gutter-md">
                    <span class="font-label text-label-md text-light-primary-container uppercase">Amanat Rektor</span>
                    <blockquote class="font-headline text-headline-md lg:text-display-lg text-light-on-primary italic text-pretty">
                        &ldquo;{{ $rector['quote'] }}&rdquo;
                    </blockquote>
                    <p class="font-body text-body-md text-light-primary-container text-pretty">{{ $rector['bio'] }}</p>
                    <div class="grid grid-cols-3 gap-gutter-sm pt-gutter-md border-t border-light-primary/40 text-center">
                        @foreach ($stats as $stat)
                            <div class="flex flex-col @if (!$loop->first && !$loop->last) border-x border-light-primary/40 @endif">
                                <span class="font-headline text-headline-sm lg:text-headline-md {{ $loop->last ? 'text-gold-soft' : 'text-light-on-primary' }} tabular-nums">{{ $stat['value'] }}</span>
                                <span class="font-label text-label-sm text-light-primary-container">{{ $stat['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="py-section-mobile lg:py-section bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
            <x-ui.section-heading eyebrow="Arah & Nilai Institusi" eyebrow-class="text-light-tertiary" title="Visi & Misi Keagamaan" />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
                <div class="lg:col-span-5 bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <x-ui.icon name="visibility" class="text-light-primary text-[22px]" />
                        <h3 class="font-title text-title-md text-light-on-surface">Visi</h3>
                    </div>
                    <p class="font-headline text-headline-sm text-light-on-surface italic">{{ $profile['vision'] }}</p>
                </div>
                <div class="lg:col-span-7 bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <x-ui.icon name="task_alt" class="text-light-primary text-[22px]" />
                        <h3 class="font-title text-title-md text-light-on-surface">Misi</h3>
                    </div>
                    <ol class="flex flex-col gap-gutter-sm">
                        @foreach ($profile['missions'] as $index => $mission)
                            <li class="flex items-start gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
                                <span class="w-6 h-6 rounded-full bg-light-primary-container text-light-on-primary-container font-mono text-mono-sm inline-flex items-center justify-center shrink-0">{{ $index + 1 }}</span>
                                <span>{{ $mission }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Studi -->
    <section class="py-section-mobile lg:py-section bg-light-background">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
            <x-ui.section-heading eyebrow="Akademik" title="Daftar Program Studi" description="Delapan program studi terakreditasi Unggul yang memadukan keilmuan agama dan sains modern." />

            <div class="w-full overflow-x-auto bg-light-surface border border-light-outline-variant rounded-md">
                <table class="w-full text-left border-collapse min-w-[620px]">
                    <thead class="bg-light-surface-container border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-md"><span class="font-label text-label-md text-light-on-surface-variant uppercase">Program Studi</span></th>
                            <th scope="col" class="px-gutter-lg py-gutter-md"><span class="font-label text-label-md text-light-on-surface-variant uppercase">Fakultas</span></th>
                            <th scope="col" class="px-gutter-lg py-gutter-md"><span class="font-label text-label-md text-light-on-surface-variant uppercase">Jenjang</span></th>
                            <th scope="col" class="px-gutter-lg py-gutter-md"><span class="font-label text-label-md text-light-on-surface-variant uppercase">Akreditasi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($profile['programs'] as $program)
                            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                                <td class="px-gutter-lg py-gutter-md font-title text-title-md text-light-on-surface">{{ $program['name'] }}</td>
                                <td class="px-gutter-lg py-gutter-md font-body text-body-md text-light-on-surface-variant">{{ $program['faculty'] }}</td>
                                <td class="px-gutter-lg py-gutter-md"><x-ui.badge variant="emerald">{{ $program['degree'] }}</x-ui.badge></td>
                                <td class="px-gutter-lg py-gutter-md"><x-ui.badge variant="gold" dot>Unggul</x-ui.badge></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Fasilitas Kampus -->
    <section class="py-section-mobile lg:py-section bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
            <x-ui.section-heading eyebrow="Sarana & Prasarana" eyebrow-class="text-light-tertiary" title="Fasilitas Kampus" />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
                @foreach ($profile['facilities'] as $facility)
                    <div class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-primary flex items-center justify-center">
                            <x-ui.icon :name="$facility['icon']" class="text-[22px]" />
                        </div>
                        <h3 class="font-title text-title-md text-light-on-surface">{{ $facility['name'] }}</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $facility['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
