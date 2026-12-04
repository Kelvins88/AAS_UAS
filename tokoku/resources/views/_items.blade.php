{{-- Pilih barang + qty. Harga final tetap dihitung di server (SaleService). --}}
<div class="table-wrap">
<table class="table">
    <thead><tr><th>Barang</th><th>Kategori</th><th class="num">Harga</th><th class="num">Stok</th><th class="num">Qty</th></tr></thead>
    <tbody>
    @forelse($products as $p)
        <tr>
            <td>
                <div class="flex items-center gap-3">
                    @if($p->image)<img src="{{ asset('storage/'.$p->image) }}" alt="" class="h-10 w-10 rounded-lg object-cover">
                    @else<div class="h-10 w-10 rounded-lg bg-gray-100"></div>@endif
                    <span class="font-medium">{{ $p->name }}</span>
                </div>
            </td>
            <td>{{ $p->category->name }}</td>
            <td class="num">Rp {{ number_format($p->price,0,',','.') }}</td>
            <td class="num">{{ $p->stock }}</td>
            <td class="num"><input type="number" name="items[{{ $p->id }}]" min="0" max="{{ $p->stock }}" value="{{ old('items.'.$p->id,0) }}" data-price="{{ $p->price }}" class="input ml-auto w-24 text-right"></td>
        </tr>
    @empty
        <tr><td colspan="5" class="py-8 text-center text-gray-400">Belum ada barang dengan stok tersedia.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-3 flex justify-end text-lg">Perkiraan total:&nbsp;<strong id="grand-total">Rp 0</strong></div>
