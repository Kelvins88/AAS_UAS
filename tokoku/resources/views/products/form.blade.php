<x-box>
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('products.update',$item) : route('products.store') }}" class="space-y-3 max-w-xl">
@csrf @if($item->exists) @method('PUT') @endif
<select name="category_id" class="w-full border rounded">@foreach($cats as $c)<option value="{{ $c->id }}" @selected(old('category_id',$item->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select>
<input name="name" value="{{ old('name',$item->name) }}" placeholder="Nama barang" class="w-full border rounded" required>
<input name="price" type="number" min="0" value="{{ old('price',$item->price) }}" placeholder="Harga jual" class="w-full border rounded" required>
<input name="buy_price" type="number" min="0" value="{{ old('buy_price',$item->buy_price ?? 0) }}" placeholder="Harga beli" class="w-full border rounded" required>
<input name="stock" type="number" min="0" value="{{ old('stock',$item->stock ?? 0) }}" placeholder="Stok" class="w-full border rounded" required>
@if($item->image)<img src="{{ asset('storage/'.$item->image) }}" class="h-20">@endif
<input type="file" name="image" accept="image/png,image/jpeg">
<button class="px-4 py-2 bg-gray-800 text-white rounded">Simpan</button>
</form>
</x-box>