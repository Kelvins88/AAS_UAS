<x-box title="Pembelian Baru" subtitle="Isi qty untuk barang yang dibeli. Stok otomatis bertambah.">
    <form method="POST" action="{{ route('purchases.store') }}" class="space-y-4">@csrf
        <div class="card max-w-md">
            <label class="label" for="supplier">Nama supplier</label>
            <input id="supplier" name="supplier" value="{{ old('supplier') }}" maxlength="100" class="input" required>
        </div>
        <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Barang</th><th class="num">Stok sekarang</th><th class="num">Qty beli</th><th class="num">Harga beli / unit</th></tr></thead>
            <tbody>
            @foreach($products as $p)
                <tr>
                    <td class="font-medium">{{ $p->name }}</td>
                    <td class="num">{{ $p->stock }}</td>
                    <td class="num"><input type="number" min="0" name="items[{{ $p->id }}][qty]" value="{{ old('items.'.$p->id.'.qty',0) }}" class="input ml-auto w-24 text-right"></td>
                    <td class="num"><input type="number" min="0" name="items[{{ $p->id }}][price]" value="{{ old('items.'.$p->id.'.price',$p->buy_price) }}" class="input ml-auto w-32 text-right"></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
        <div class="flex gap-2"><button class="btn-primary">Simpan pembelian</button><a href="{{ route('purchases.index') }}" class="btn-light">Batal</a></div>
    </form>
</x-box>
