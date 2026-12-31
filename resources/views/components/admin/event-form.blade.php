@props(['event' => null, 'categories' => [], 'statuses' => []])

<div class="flex flex-col gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <label for="title" class="font-label text-label-md text-light-on-surface">Judul Kajian <span class="text-error">*</span></label>
        <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title', $event?->title) }}"
            class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
        @error('title') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <label for="speaker" class="font-label text-label-md text-light-on-surface">Penceramah / Narasumber <span class="text-error">*</span></label>
            <input id="speaker" name="speaker" type="text" required maxlength="255" value="{{ old('speaker', $event?->speaker) }}"
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
            @error('speaker') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="event_date" class="font-label text-label-md text-light-on-surface">Tanggal &amp; Waktu <span class="text-error">*</span></label>
            <input id="event_date" name="event_date" type="datetime-local" required
                value="{{ old('event_date', $event?->event_date?->format('Y-m-d\TH:i')) }}"
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
            @error('event_date') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="location" class="font-label text-label-md text-light-on-surface">Lokasi / Ruangan <span class="text-error">*</span></label>
            <input id="location" name="location" type="text" required maxlength="255" value="{{ old('location', $event?->location) }}"
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
            @error('location') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="category" class="font-label text-label-md text-light-on-surface">Kategori Kajian <span class="text-error">*</span></label>
            <select id="category" name="category" required
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(old('category', $event?->category) === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="status" class="font-label text-label-md text-light-on-surface">Status Pelaksanaan <span class="text-error">*</span></label>
            <select id="status" name="status" required
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">
                @foreach ($statuses as $key => $meta)
                    <option value="{{ $key }}" @selected(old('status', $event?->status ?? 'akan_datang') === $key)>{{ $meta['label'] }}</option>
                @endforeach
            </select>
            @error('status') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs md:col-span-2">
            <label for="image" class="font-label text-label-md text-light-on-surface">Gambar / Poster Kajian (JPG/PNG/WebP, maks. 2 MB)</label>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-sm">
            @error('image') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
            @if ($event?->image)
                <div class="flex items-center gap-gutter-sm pt-gutter-xs">
                    <img src="{{ \App\Support\ImageUploader::url($event->image) }}" alt="{{ $event->title }}"
                        class="w-24 h-16 object-cover rounded border border-light-outline-variant shrink-0">
                    <span class="font-mono text-mono-sm text-light-on-surface-variant break-all">Gambar saat ini: {{ \App\Support\ImageUploader::url($event->image) }}</span>
                </div>
            @endif
        </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="description" class="font-label text-label-md text-light-on-surface">Deskripsi Kajian <span class="text-error">*</span></label>
        <textarea id="description" name="description" rows="6" required
            class="rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md">{{ old('description', $event?->description) }}</textarea>
        @error('description') <span class="font-body text-body-sm text-error">{{ $message }}</span> @enderror
    </div>
</div>
