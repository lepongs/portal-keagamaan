@props(['user' => null])

<div class="flex flex-col gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <label for="name" class="font-label text-label-md text-light-on-surface">Nama Lengkap <span class="text-error">*</span></label>
        <input id="name" name="name" type="text" required maxlength="255" value="{{ old('name', $user?->name) }}"
            class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
        @error('name') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <label for="email" class="font-label text-label-md text-light-on-surface">Alamat Email <span class="text-error">*</span></label>
            <input id="email" name="email" type="email" required value="{{ old('email', $user?->email) }}"
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
            @error('email') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="role" class="font-label text-label-md text-light-on-surface">Role <span class="text-error">*</span></label>
            <select id="role" name="role" required
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
                <option value="admin" @selected(old('role', $user?->role) === 'admin')>Admin — Akses penuh</option>
                <option value="editor" @selected(old('role', $user?->role ?? 'editor') === 'editor')>Editor — Konten saja</option>
            </select>
            @error('role') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="password" class="font-label text-label-md text-light-on-surface">Kata Sandi {{ $user ? '(kosongkan bila tidak diubah)' : '*' }}</label>
            <input id="password" name="password" type="password" @required(! $user) autocomplete="new-password"
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
            @error('password') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="password_confirmation" class="font-label text-label-md text-light-on-surface">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
        </div>
    </div>
</div>
