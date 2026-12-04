<x-box title="Kategori" subtitle="Master kategori barang">
    <x-slot name="actions"><a href="{{ route('categories.create') }}" class="btn-primary">+ Tambah kategori</a></x-slot>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Nama</th><th class="num">Jumlah barang</th><th class="num">Aksi</th></tr></thead>
        <tbody>
        @forelse($items as $c)
            <tr>
                <td class="font-medium">{{ $c->name }}</td>
                <td class="num">{{ $c->products_count }}</td>
                <td class="num">
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('categories.edit',$c) }}" class="link">Edit</a>
                        <form method="POST" action="{{ route('categories.destroy',$c) }}" data-confirm="Hapus kategori {{ $c->name }}?">@csrf @method('DELETE')<button class="link-danger">Hapus</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="py-8 text-center text-gray-400">Belum ada kategori.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</x-box>
