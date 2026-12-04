<div class="table-wrap">
<table class="table">
    <thead><tr><th>Barang</th><th class="num">Harga</th><th class="num">Qty</th><th class="num">Subtotal</th></tr></thead>
    <tbody>
    @foreach($sale->items as $i)
        <tr><td>{{ $i->product->name }}</td><td class="num">Rp {{ number_format($i->price,0,',','.') }}</td><td class="num">{{ $i->qty }}</td><td class="num">Rp {{ number_format($i->price*$i->qty,0,',','.') }}</td></tr>
    @endforeach
    </tbody>
    <tfoot><tr class="bg-gray-50"><td colspan="3" class="num font-semibold">Total</td><td class="num text-base font-bold">Rp {{ number_format($sale->total,0,',','.') }}</td></tr></tfoot>
</table>
</div>
