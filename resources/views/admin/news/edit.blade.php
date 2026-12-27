<x-layouts.admin title="Ubah Berita — Universitas Islam Madani" header="Ubah Berita">
    <div class="flex items-center justify-between">
        <h1 class="font-headline text-headline-md text-light-on-surface">Ubah Berita</h1>
        <a href="{{ route('admin.news.index') }}" class="font-label text-label-md text-light-primary hover:underline">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')
        <x-admin.news-form :news="$news" :categories="$categories" />
        <div class="flex justify-end gap-gutter-sm">
            <x-ui.button type="submit" icon="save">Simpan Perubahan</x-ui.button>
        </div>
    </form>
</x-layouts.admin>
