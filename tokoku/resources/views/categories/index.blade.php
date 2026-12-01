<x-box>
<div class="flex justify-between mb-3"><h2 class="font-semibold text-lg">Kategori</h2><a href="{{ route('categories.create') }}" class="px-3 py-1 bg-gray-800 text-white rounded">+ Tambah</a></div>
<table class="w-full text-sm"><tr class="text-left border-b"><th>Nama</th><th>Jumlah barang</th><th></th></tr>
@foreach($items as $c)<tr class="border-b"><td>{{ $c->name }}</td><td>{{ $c->products_count }}</td>
<td class="text-right"><a href="{{ route('categories.edit',$c) }}" class="text-blue-600">Edit</a>
<form method="POST" action="{{ route('categories.destroy',$c) }}" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form></td></tr>@endforeach</table>
</x-box>