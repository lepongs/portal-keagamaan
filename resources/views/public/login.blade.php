<x-layouts.public title="Masuk Portal Akademik — Universitas Islam Madani">
    <section class="bg-light-surface-container-low py-section-mobile lg:py-section border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-page-margin-mobile lg:px-page-margin">
            <div class="max-w-md mx-auto bg-light-surface border border-light-outline-variant rounded-lg p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs border-b border-light-outline-variant pb-gutter-md">
                    <span class="font-label text-label-md text-light-primary uppercase">Portal Pengelolaan</span>
                    <h1 class="font-headline text-headline-md text-light-on-surface">Masuk Portal Akademik</h1>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Gunakan akun Admin atau Editor untuk mengelola konten portal.</p>
                </div>

                @if ($errors->any())
                    <div class="rounded border border-error/40 bg-light-error-container text-light-on-error-container p-gutter-md font-body text-body-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-gutter-md">
                    @csrf
                    <div class="flex flex-col gap-gutter-xs">
                        <label for="page-login-email" class="font-label text-label-md text-light-on-surface">Email / NIP / NIM</label>
                        <input id="page-login-email" name="email" type="email" required autocomplete="username" placeholder="admin@uimadani.ac.id" value="{{ old('email') }}"
                            class="rounded border-light-outline-variant bg-light-surface-container-low text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <label for="page-login-pass" class="font-label text-label-md text-light-on-surface">Kata Sandi</label>
                        <input id="page-login-pass" name="password" type="password" required autocomplete="current-password" placeholder="••••••••"
                            class="rounded border-light-outline-variant bg-light-surface-container-low text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                    </div>
                    <label class="inline-flex items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                        <input type="checkbox" name="remember" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                        Ingat sesi saya
                    </label>
                    <x-ui.button type="submit" icon="login" class="w-full">Masuk ke Dashboard</x-ui.button>
                </form>

                <a href="{{ route('home') }}" class="font-label text-label-md text-light-primary hover:text-light-tertiary text-center">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
</x-layouts.public>
