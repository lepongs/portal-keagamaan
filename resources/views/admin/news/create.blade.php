<x-layouts.admin title="Tambah Berita — Universitas Islam Madani" header="Tambah Berita">
    <div class="flex items-center justify-between">
        <h1 class="font-headline text-headline-md text-light-on-surface">Tambah Berita Baru</h1>
        <a href="{{ route('admin.news.index') }}" class="font-label text-label-md text-light-primary hover:underline">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-lg">
        @csrf
        <x-admin.news-form :categories="$categories" />
        <div class="flex justify-end gap-gutter-sm">
            <x-ui.button type="submit" icon="save">Simpan Berita</x-ui.button>
        </div>
    </form>
</x-layouts.admin>
