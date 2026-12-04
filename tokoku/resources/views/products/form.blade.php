<x-box :title="$item->exists ? 'Edit Barang' : 'Tambah Barang'">
    <form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('products.update',$item) : route('products.store') }}" class="card grid max-w-3xl gap-5 md:grid-cols-3">
        @csrf @if($item->exists) @method('PUT') @endif
        <div class="space-y-4 md:col-span-2">
            <div>
                <label class="label" for="name">Nama barang</label>
                <input id="name" name="name" value="{{ old('name',$item->name) }}" maxlength="120" class="input" required>
            </div>
            <div>
                <label class="label" for="category_id">Kategori</label>
                <select id="category_id" name="category_id" class="input" required>
                    @foreach($cats as $c)<option value="{{ $c->id }}" @selected(old('category_id',$item->category_id)==$c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div><label class="label" for="price">Harga jual</label><input id="price" name="price" type="number" min="0" value="{{ old('price',$item->price) }}" class="input" required></div>
                <div><label class="label" for="buy_price">Harga beli</label><input id="buy_price" name="buy_price" type="number" min="0" value="{{ old('buy_price',$item->buy_price ?? 0) }}" class="input" required></div>
                <div><label class="label" for="stock">Stok</label><input id="stock" name="stock" type="number" min="0" value="{{ old('stock',$item->stock ?? 0) }}" class="input" required></div>
            </div>
        </div>
        <div>
            <label class="label">Gambar barang</label>
            <img id="img-preview" src="{{ $item->image ? asset('storage/'.$item->image) : '' }}" alt="" class="{{ $item->image ? '' : 'hidden' }} mb-3 aspect-square w-full rounded-lg border object-cover">
            <input type="file" name="image" accept="image/png,image/jpeg" data-preview="img-preview" class="input-file">
            <p class="hint">JPG/PNG, maks. 2 MB</p>
        </div>
        <div class="flex gap-2 md:col-span-3">
            <button class="btn-primary">Simpan</button>
            <a href="{{ route('products.index') }}" class="btn-light">Batal</a>
        </div>
    </form>
</x-box>
