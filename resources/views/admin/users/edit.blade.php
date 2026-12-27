<x-layouts.admin title="Ubah Pengguna — Universitas Islam Madani" header="Ubah Pengguna">
    <div class="flex items-center justify-between">
        <h1 class="font-headline text-headline-md text-light-on-surface">Ubah Pengguna</h1>
        <a href="{{ route('admin.users.index') }}" class="font-label text-label-md text-light-primary hover:underline">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="bg-light-surface border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')
        <x-admin.user-form :user="$user" />
        <div class="flex justify-end">
            <x-ui.button type="submit" icon="save">Simpan Perubahan</x-ui.button>
        </div>
    </form>
</x-layouts.admin>
