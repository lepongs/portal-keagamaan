@php
    $site = \App\Support\PortalData::site();
@endphp

<footer class="bg-light-on-primary-container text-light-on-primary border-t-4 border-brand-gold">
    <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin py-section-mobile lg:py-section grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-4 flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-sm">
                <div class="w-10 h-10 rounded-md bg-light-primary flex items-center justify-center border border-brand-gold shrink-0">
                    <x-ui.icon name="mosque" class="text-light-on-primary text-[22px]" />
                </div>
                <span class="font-headline text-headline-md text-light-on-primary">{{ $site['name'] }}</span>
            </div>
            <p class="font-body text-body-md text-light-primary-container max-w-sm text-pretty">
                Mencetak generasi cendekiawan muslim yang unggul dalam ilmu pengetahuan, teknologi, serta berpegang teguh pada nilai-nilai akhlakul karimah.
            </p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
            <h3 class="font-title text-title-md text-light-on-primary border-b border-light-primary pb-gutter-xs">Tautan Cepat</h3>
            <ul class="flex flex-col gap-gutter-xs">
                <li><a href="{{ route('home') }}" class="font-body text-body-sm text-light-primary-container hover:text-light-on-primary transition-colors duration-state-change">Beranda</a></li>
                <li><a href="{{ route('berita.index') }}" class="font-body text-body-sm text-light-primary-container hover:text-light-on-primary transition-colors duration-state-change">Berita Terkini</a></li>
                <li><a href="{{ route('pengumuman.index') }}" class="font-body text-body-sm text-light-primary-container hover:text-light-on-primary transition-colors duration-state-change">Pengumuman</a></li>
                <li><a href="{{ route('agenda-kajian.index') }}" class="font-body text-body-sm text-light-primary-container hover:text-light-on-primary transition-colors duration-state-change">Agenda Kajian</a></li>
                <li><a href="{{ route('profil.index') }}" class="font-body text-body-sm text-light-primary-container hover:text-light-on-primary transition-colors duration-state-change">Profil Kampus</a></li>
            </ul>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
            <h3 class="font-title text-title-md text-light-on-primary border-b border-light-primary pb-gutter-xs">Kontak Kampus</h3>
            <div class="flex items-start gap-gutter-sm text-light-primary-container">
                <x-ui.icon name="location_on" class="text-[18px] mt-0.5 text-brand-gold shrink-0" />
                <span class="font-body text-body-sm">{{ $site['address'] }}</span>
            </div>
            <div class="flex items-center gap-gutter-sm text-light-primary-container">
                <x-ui.icon name="call" class="text-[18px] text-brand-gold shrink-0" />
                <a href="tel:+627425501299" class="font-mono text-mono-sm tabular-nums hover:text-light-on-primary">{{ $site['phone'] }}</a>
            </div>
            <div class="flex items-center gap-gutter-sm text-light-primary-container min-w-0">
                <x-ui.icon name="mail" class="text-[18px] text-brand-gold shrink-0" />
                <a href="mailto:{{ $site['email'] }}" class="font-body text-body-sm truncate hover:text-light-on-primary">{{ $site['email'] }}</a>
            </div>
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-sm">
            <h3 class="font-title text-title-md text-light-on-primary border-b border-light-primary pb-gutter-xs">Media Sosial</h3>
            <p class="font-body text-body-sm text-light-primary-container">Ikuti informasi kajian resmi kami:</p>
            <div class="flex items-center gap-gutter-sm pt-gutter-xs">
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram Universitas Islam Madani" class="w-10 h-10 rounded-full bg-light-primary flex items-center justify-center border border-brand-gold hover:bg-brand-gold transition-colors duration-state-change">
                    <x-ui.icon name="photo_camera" class="text-[18px]" />
                </a>
                <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube Universitas Islam Madani" class="w-10 h-10 rounded-full bg-light-primary flex items-center justify-center border border-brand-gold hover:bg-brand-gold transition-colors duration-state-change">
                    <x-ui.icon name="play_circle" class="text-[18px]" />
                </a>
                <a href="{{ route('agenda-kajian.index') }}" aria-label="Portal Agenda Kajian" class="w-10 h-10 rounded-full bg-light-primary flex items-center justify-center border border-brand-gold hover:bg-brand-gold transition-colors duration-state-change">
                    <x-ui.icon name="public" class="text-[18px]" />
                </a>
            </div>
        </div>
    </div>

    <div class="border-t border-light-primary py-gutter-md px-page-margin-mobile lg:px-page-margin">
        <div class="max-w-[1240px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-gutter-sm text-light-primary-container">
            <span class="font-body text-body-sm">&copy; 2026 Universitas Islam Madani. Hak Cipta Dilindungi.</span>
            <span class="font-body text-body-sm">Akreditasi Unggul BAN-PT</span>
        </div>
    </div>
</footer>
