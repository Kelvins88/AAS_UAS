<x-box>
<div class="flex justify-between mb-3"><h2 class="font-semibold text-lg">Barang</h2><a href="{{ route('products.create') }}" class="px-3 py-1 bg-gray-800 text-white rounded">+ Tambah</a></div>
<table class="w-full text-sm"><tr class="text-left border-b"><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga jual</th><th>Harga beli</th><th>Stok</th><th></th></tr>
@foreach($items as $p)<tr class="border-b">
<td>@if($p->image)<img src="{{ asset('storage/'.$p->image) }}" class="h-10 w-10 object-cover">@endif</td>
<td>{{ $p->name }}</td><td>{{ $p->category->name }}</td><td>{{ number_format($p->price,0,',','.') }}</td><td>{{ number_format($p->buy_price,0,',','.') }}</td><td>{{ $p->stock }}</td>
<td class="text-right"><a href="{{ route('products.edit',$p) }}" class="text-blue-600">Edit</a>
<form method="POST" action="{{ route('products.destroy',$p) }}" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form></td></tr>@endforeach</table>
{{ $items->links() }}
</x-box>