<x-layouts.admin title="Ubah Agenda Kajian — Universitas Islam Madani" header="Ubah Agenda Kajian">
    <div class="flex items-center justify-between">
        <h1 class="font-headline text-headline-md text-light-on-surface">Ubah Agenda Kajian</h1>
        <a href="{{ route('admin.events.index') }}" class="font-label text-label-md text-light-primary hover:underline">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')
        <x-admin.event-form :event="$event" :categories="$categories" :statuses="$statuses" />
        <div class="flex justify-end">
            <x-ui.button type="submit" icon="save">Simpan Perubahan</x-ui.button>
        </div>
    </form>
</x-layouts.admin>
