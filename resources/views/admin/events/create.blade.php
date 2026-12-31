<x-layouts.admin title="Tambah Agenda Kajian — Universitas Islam Madani" header="Tambah Agenda Kajian">
    <div class="flex items-center justify-between">
        <h1 class="font-headline text-headline-md text-light-on-surface">Tambah Agenda Kajian Baru</h1>
        <a href="{{ route('admin.events.index') }}" class="font-label text-label-md text-light-primary hover:underline">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-lg">
        @csrf
        <x-admin.event-form :categories="$categories" :statuses="$statuses" />
        <div class="flex justify-end">
            <x-ui.button type="submit" icon="save">Simpan Agenda Kajian</x-ui.button>
        </div>
    </form>
</x-layouts.admin>
