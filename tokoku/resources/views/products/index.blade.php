<x-box title="Barang" subtitle="Master data barang, harga dan stok">
    <x-slot name="actions"><a href="{{ route('products.create') }}" class="btn-primary">+ Tambah barang</a></x-slot>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Barang</th><th>Kategori</th><th class="num">Harga jual</th><th class="num">Harga beli</th><th class="num">Stok</th><th class="num">Aksi</th></tr></thead>
        <tbody>
        @forelse($items as $p)
            <tr>
                <td>
                    <div class="flex items-center gap-3">
                        @if($p->image)<img src="{{ asset('storage/'.$p->image) }}" alt="" class="h-11 w-11 rounded-lg object-cover">
                        @else<div class="flex h-11 w-11 items-center justify-center rounded-lg bg-gray-100 text-xs text-gray-400">—</div>@endif
                        <span class="font-medium">{{ $p->name }}</span>
                    </div>
                </td>
                <td>{{ $p->category->name }}</td>
                <td class="num">Rp {{ number_format($p->price,0,',','.') }}</td>
                <td class="num">Rp {{ number_format($p->buy_price,0,',','.') }}</td>
                <td class="num">@if($p->stock <= 5)<span class="badge-red">{{ $p->stock }}</span>@else{{ $p->stock }}@endif</td>
                <td class="num">
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('products.edit',$p) }}" class="link">Edit</a>
                        <form method="POST" action="{{ route('products.destroy',$p) }}" data-confirm="Hapus barang {{ $p->name }}?">@csrf @method('DELETE')<button class="link-danger">Hapus</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-8 text-center text-gray-400">Belum ada barang.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-box>
