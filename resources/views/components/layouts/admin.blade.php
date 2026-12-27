<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Admin — Universitas Islam Madani' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-light-surface-container-low text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Sidebar -->
        <aside class="lg:w-64 shrink-0 bg-light-primary text-light-on-primary border-b-2 lg:border-b-0 lg:border-r-2 border-brand-gold">
            <div class="p-gutter-lg border-b border-light-on-primary/20">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm">
                    <span class="w-9 h-9 rounded bg-light-surface flex items-center justify-center shrink-0">
                        <x-ui.icon name="account_balance" class="text-light-primary text-[20px]" />
                    </span>
                    <span class="flex flex-col">
                        <span class="font-headline text-headline-sm leading-tight">UI Madani</span>
                        <span class="font-label text-label-sm text-light-primary-container">Dashboard Pengelolaan</span>
                    </span>
                </a>
            </div>

            @php
                $navigation = [
                    ['label' => 'Dashboard', 'route' => route('admin.dashboard'), 'match' => 'admin.dashboard', 'icon' => 'dashboard'],
                    ['label' => 'Berita', 'route' => route('admin.news.index'), 'match' => 'admin.news.*', 'icon' => 'article'],
                    ['label' => 'Pengumuman', 'route' => route('admin.announcements.index'), 'match' => 'admin.announcements.*', 'icon' => 'campaign'],
                    ['label' => 'Agenda Kajian', 'route' => route('admin.events.index'), 'match' => 'admin.events.*', 'icon' => 'event'],
                ];

                if (auth()->user()?->isAdmin()) {
                    $navigation[] = ['label' => 'Manajemen Pengguna', 'route' => route('admin.users.index'), 'match' => 'admin.users.*', 'icon' => 'group'];
                }
            @endphp

            <nav style="flex-direction: column" aria-label="Navigasi Dashboard" class="p-gutter-sm flex lg:flex-col gap-gutter-xs overflow-x-auto">
                @foreach ($navigation as $item)
                    <a href="{{ $item['route'] }}"
                        @if (request()->routeIs($item['match'])) aria-current="page" @endif
                        class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded font-label text-label-lg whitespace-nowrap transition-colors {{ request()->routeIs($item['match']) ? 'bg-light-surface text-light-primary' : 'text-light-on-primary hover:bg-light-on-primary-container/20' }}">
                        <x-ui.icon :name="$item['icon']" class="text-[18px]" />
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <!-- Main Column -->
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="bg-light-surface border-b border-light-outline-variant px-page-margin-mobile lg:px-page-margin py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
                <div class="flex flex-col">
                    <span class="font-label text-label-sm text-light-primary uppercase">Portal Keagamaan UIM</span>
                    <span class="font-title text-title-md text-light-on-surface">{{ $header ?? 'Dashboard' }}</span>
                </div>
                <div class="flex items-center gap-gutter-md">
                    <div class="text-right">
                        <span class="block font-label text-label-md text-light-on-surface">{{ auth()->user()?->name }}</span>
                        <span class="font-mono text-mono-sm text-light-on-surface-variant uppercase">{{ auth()->user()?->role }}</span>
                    </div>
                    <a href="{{ route('home') }}" class="font-label text-label-md text-light-primary hover:underline whitespace-nowrap">Lihat Situs</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-ui.button type="submit" variant="outline" size="sm" icon="logout">Keluar</x-ui.button>
                    </form>
                </div>
            </header>

            <main style="padding: 20px;" class="flex-1 p-page-margin-mobile lg:p-page-margin max-w-[1240px] w-full mx-auto flex flex-col gap-gutter-lg">
                @if (session('status'))
                    <div class="rounded border border-light-primary/40 bg-light-primary-container text-light-on-primary-container px-gutter-md py-gutter-sm font-body text-body-sm">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded border border-error/40 bg-light-error-container text-light-on-error-container px-gutter-md py-gutter-md font-body text-body-sm">
                        <ul class="list-disc pl-gutter-lg flex flex-col gap-gutter-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
