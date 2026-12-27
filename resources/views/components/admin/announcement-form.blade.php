@props(['announcement' => null])

@php
    $isActive = old('is_active', $announcement?->is_active ?? true);
@endphp

<div class="flex flex-col gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <label for="title" class="font-label text-label-md text-light-on-surface">Judul Pengumuman <span class="text-error">*</span></label>
        <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title', $announcement?->title) }}"
            class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
        @error('title') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="content" class="font-label text-label-md text-light-on-surface">Isi Pengumuman <span class="text-error">*</span></label>
        <textarea id="content" name="content" rows="8" required
            class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">{{ old('content', $announcement?->content) }}</textarea>
        <span class="font-body text-body-sm text-light-on-surface-variant">Paragraf pertama digunakan sebagai ringkasan pada halaman daftar pengumuman.</span>
        @error('content') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
    </div>

    <input type="hidden" name="is_active" value="0">
    <label class="inline-flex items-center gap-gutter-sm font-label text-label-md text-light-on-surface">
        <input type="checkbox" name="is_active" value="1" @checked($isActive) class="rounded border-light-outline-variant text-light-primary">
        Tampilkan pengumuman di halaman publik (aktif)
    </label>
    @error('is_active') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
</div>
