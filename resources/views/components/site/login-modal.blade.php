<div
    x-data="{ open: false }"
    @open-login.window="open = true"
    @keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    x-transition.opacity.duration.150ms
    class="fixed inset-0 z-50 bg-light-on-background/60 flex items-center justify-center p-gutter-md"
    role="dialog"
    aria-modal="true"
    aria-labelledby="login-modal-title"
>
    <div @click.self="open = false" class="w-full flex justify-center">
        <div x-show="open" x-cloak x-transition.scale.duration.250ms.ease-surface-enter
            class="bg-light-surface border border-light-outline-variant rounded-lg max-w-md w-full p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
                <h2 id="login-modal-title" class="font-headline text-headline-md text-light-on-surface">Masuk Portal Akademik</h2>
                <button type="button" @click="open = false" aria-label="Tutup dialog"
                    class="text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change">
                    <x-ui.icon name="close" class="text-[22px]" />
                </button>
            </div>

            @if ($errors->any())
                <div class="rounded border border-error/40 bg-light-error-container text-light-on-error-container p-gutter-md font-body text-body-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-gutter-md">
                @csrf
                <div class="flex flex-col gap-gutter-xs">
                    <label for="login-email" class="font-label text-label-md text-light-on-surface">Email / NIP / NIM</label>
                    <input id="login-email" name="email" type="email" required autocomplete="username" placeholder="admin@uimadani.ac.id" value="{{ old('email') }}"
                        class="rounded border-light-outline-variant bg-light-surface-container-low text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary" style="padding: 10px;">
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <label for="login-pass" class="font-label text-label-md text-light-on-surface">Kata Sandi</label>
                    <input id="login-pass" name="password" type="password" required autocomplete="current-password" placeholder="••••••••"
                        class="rounded border-light-outline-variant bg-light-surface-container-low text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary" style="padding: 10px;">
                </div>
                <label class="inline-flex items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                    <input type="checkbox" name="remember" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                    Ingat sesi saya
                </label>
                <button type="submit"
                    class="w-full bg-light-primary text-light-on-primary py-gutter-sm rounded border border-light-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change ease-state-change">
                    Masuk ke Dashboard
                </button>
            </form>

            <p class="font-body text-body-sm text-light-on-surface-variant text-center">
                Halaman pengelolaan khusus civitas akademika UIM.
            </p>
        </div>
    </div>
</div>
