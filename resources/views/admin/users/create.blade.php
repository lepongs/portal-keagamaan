<x-layouts.admin title="Tambah Pengguna — Universitas Islam Madani" header="Tambah Pengguna">
    <div class="flex items-center justify-between">
        <h1 class="font-headline text-headline-md text-light-on-surface">Tambah Pengguna Baru</h1>
        <a href="{{ route('admin.users.index') }}" class="font-label text-label-md text-light-primary hover:underline">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ route('admin.users.store') }}" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-lg">
        @csrf
        <x-admin.user-form />
        <div class="flex justify-end">
            <x-ui.button type="submit" icon="save">Simpan Pengguna</x-ui.button>
        </div>
    </form>
</x-layouts.admin>
