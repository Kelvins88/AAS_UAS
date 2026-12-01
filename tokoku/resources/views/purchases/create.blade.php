<x-box>
<h2 class="font-semibold text-lg mb-3">Pembelian Baru</h2>
<form method="POST" action="{{ route('purchases.store') }}" class="space-y-3">@csrf
<input name="supplier" value="{{ old('supplier') }}" placeholder="Nama supplier" class="border rounded" required>
<table class="w-full text-sm"><tr class="text-left border-b"><th>Barang</th><th>Stok</th><th>Qty beli</th><th>Harga beli</th></tr>
@foreach($products as $p)<tr class="border-b"><td>{{ $p->name }}</td><td>{{ $p->stock }}</td>
<td><input type="number" min="0" name="items[{{ $p->id }}][qty]" value="{{ old('items.'.$p->id.'.qty',0) }}" class="w-24 border rounded"></td>
<td><input type="number" min="0" name="items[{{ $p->id }}][price]" value="{{ old('items.'.$p->id.'.price',$p->buy_price) }}" class="w-28 border rounded"></td></tr>@endforeach</table>
<button class="px-4 py-2 bg-gray-800 text-white rounded">Simpan Pembelian</button>
</form>
</x-box>