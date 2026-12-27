@php
    $navItems = [
        ['label' => 'Beranda', 'route' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Berita', 'route' => route('berita.index'), 'active' => request()->routeIs('berita.*')],
        ['label' => 'Pengumuman', 'route' => route('pengumuman.index'), 'active' => request()->routeIs('pengumuman.*')],
        ['label' => 'Agenda Kajian', 'route' => route('agenda-kajian.index'), 'active' => request()->routeIs('agenda-kajian.*')],
        ['label' => 'Profil', 'route' => route('profil.index'), 'active' => request()->routeIs('profil.*')],
    ];
@endphp

<!-- Top Utility Accent Bar -->
<div class="bg-light-primary text-light-on-primary py-gutter-xs px-page-margin-mobile lg:px-page-margin">
    <div class="max-w-[1240px] mx-auto flex items-center justify-between gap-gutter-md">
        <span class="font-label text-label-sm md:hidden">Portal Resmi UIM</span>
        <span class="hidden md:inline font-label text-label-sm">Portal Resmi Akademik &amp; Dakwah Kampus</span>
        <div class="hidden sm:flex items-center gap-gutter-lg">
            <!-- <span class="font-mono text-mono-sm tabular-nums">16 Rajab 1448 H • 26 Des 2026</span> -->
            <!-- <span class="font-label text-label-sm">Penerimaan Mahasiswa Baru 2027 Dibuka</span> -->
        </div>
        <!-- <span class="sm:hidden font-mono text-mono-sm tabular-nums">26 Des 2026</span> -->
    </div>
</div>

<!-- Navigation Bar -->
<header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant" x-data="mobileNav">
    <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin h-16 md:h-20 flex items-center justify-between gap-gutter-sm lg:gap-gutter-lg">
        <!-- Logo Universitas -->
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold rounded min-w-0">
            <div class="w-9 h-9 md:w-11 md:h-11 rounded-md bg-light-primary flex items-center justify-center border border-brand-gold shrink-0">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true" class="md:w-[26px] md:h-[26px]">
                    <path d="M12 3L4 8.5V19H20V8.5L12 3Z" stroke="#FFFFFF" stroke-width="1.75" stroke-linejoin="round"/>
                    <circle cx="12" cy="10.5" r="2.5" stroke="#D97706" stroke-width="1.75"/>
                    <path d="M8 19V16C8 14.8954 9.79086 14 12 14C14.2091 14 16 14.8954 16 16V19" stroke="#FFFFFF" stroke-width="1.75"/>
                </svg>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-md md:text-headline-sm text-light-on-surface leading-tight md:hidden">UI Madani</span>
                <span class="font-label text-label-sm text-light-primary md:hidden">Portal Keagamaan</span>
                <span class="hidden md:block font-headline text-headline-sm text-light-on-surface leading-tight">Universitas Islam Madani</span>
                <span class="hidden md:block font-label text-label-sm text-light-primary">{{ \App\Support\PortalData::site()['tagline'] }}</span>
            </div>
        </a>

        <!-- Menu Utama Desktop -->
        <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-gutter-xl">
            @foreach ($navItems as $item)
                <a href="{{ $item['route'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="font-label text-label-lg py-gutter-xs border-b-2 transition-colors duration-state-change ease-state-change {{ $item['active'] ? 'text-light-primary border-brand-gold' : 'text-light-on-surface border-transparent hover:text-light-primary hover:border-light-outline-variant' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <!-- Tombol Login / Dashboard & Hamburger -->
        <div class="flex items-center gap-gutter-xs md:gap-gutter-sm shrink-0">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-gutter-xs bg-light-primary text-light-on-primary px-gutter-md md:px-gutter-lg py-gutter-xs md:py-gutter-sm rounded border border-brand-gold font-label text-label-lg">
                    <x-ui.icon name="dashboard" class="text-[16px]" />
                    <span>Dashboard</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-ui.button type="submit" variant="outline" size="sm" icon="logout" aria-label="Keluar">
                        <span class="hidden sm:inline">Keluar</span>
                    </x-ui.button>
                </form>
            @else
                <x-ui.button
                    icon="login"
                    size="sm"
                    class="md:px-gutter-lg md:py-gutter-sm md:text-label-lg"
                    @click="$dispatch('open-login')"
                >
                    <span class="hidden sm:inline">Login Admin</span>
                    <span class="sm:hidden">Login</span>
                </x-ui.button>
            @endauth
            <button
                type="button"
                aria-label="Buka menu navigasi"
                :aria-expanded="open.toString()"
                aria-controls="mobile-nav"
                @click="toggle()"
                class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change">
                <x-ui.icon name="menu" class="text-[20px]" x-show="!open" />
                <x-ui.icon name="close" class="text-[20px]" x-show="open" x-cloak />
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown Nav -->
    <nav id="mobile-nav" x-show="open" x-cloak x-transition.duration.250ms aria-label="Navigasi Mobile"
        class="md:hidden border-t border-light-outline-variant bg-light-surface px-page-margin-mobile py-gutter-md flex flex-col gap-gutter-xs">
        @foreach ($navItems as $item)
            <a href="{{ $item['route'] }}" @click="close()"
                class="font-label text-label-lg py-gutter-sm border-b border-light-outline-variant last:border-b-0 {{ $item['active'] ? 'text-light-primary' : 'text-light-on-surface' }}">
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
</header>
