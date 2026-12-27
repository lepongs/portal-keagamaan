@props(['news' => null, 'categories' => []])

<div class="flex flex-col gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <label for="title" class="font-label text-label-md text-light-on-surface">Judul Berita <span class="text-error">*</span></label>
        <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title', $news?->title) }}"
            class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
        @error('title') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <label for="category_id" class="font-label text-label-md text-light-on-surface">Kategori <span class="text-error">*</span></label>
            <select id="category_id" name="category_id" required
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $news?->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="image" class="font-label text-label-md text-light-on-surface">Gambar Utama (JPG/PNG/WebP, maks. 2 MB)</label>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-sm">
            @error('image') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            @if ($news?->image)
                <span class="font-mono text-mono-sm text-light-on-surface-variant">Gambar saat ini: {{ \App\Support\ImageUploader::url($news->image) }}</span>
            @endif
        </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="content" class="font-label text-label-md text-light-on-surface">Isi Berita <span class="text-error">*</span></label>
        <textarea id="content" name="content" rows="10" required
            class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">{{ old('content', $news?->content) }}</textarea>
        <span class="font-body text-body-sm text-light-on-surface-variant">Paragraf pertama digunakan sebagai ringkasan pada halaman daftar berita.</span>
        @error('content') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
    </div>
</div>
