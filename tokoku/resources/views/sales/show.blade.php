<x-box>
<h2 class="font-semibold text-lg mb-2">{{ $sale->code }}</h2>
<p class="text-sm mb-3">Pelanggan: {{ $sale->customer->name ?? 'Umum' }} | Tipe: {{ $sale->type }} | Status: {{ $sale->status }} | Bayar: {{ $sale->payment_status }}</p>
@include('_sale_items')
<h3 class="font-semibold mt-4">Pembayaran</h3>
@foreach($sale->payments as $p)<div class="flex gap-3 items-center text-sm border-b py-1"><span>{{ $p->method }} • {{ $p->status }}</span>
@if($p->proof)<a href="{{ route('payments.proof',$p) }}" target="_blank" class="text-blue-600">Lihat bukti</a>@endif
@if($p->status==='menunggu')<form method="POST" action="{{ route('payments.verify',$p) }}" class="inline">@csrf @method('PATCH')<button name="action" value="terima" class="text-green-700">Terima</button> <button name="action" value="tolak" class="text-red-700">Tolak</button></form>@endif</div>@endforeach
@if($sale->payment_status!=='lunas' && $sale->status!=='batal')<form method="POST" action="{{ route('sales.cash',$sale) }}" class="mt-2">@csrf<button class="px-3 py-1 bg-green-700 text-white rounded">Catat bayar tunai</button></form>@endif
@if($sale->status!=='batal')<form method="POST" action="{{ route('sales.status',$sale) }}" class="mt-4 flex gap-2">@csrf @method('PATCH')
<select name="status" class="border rounded">@foreach(['diproses','selesai','batal'] as $s)<option value="{{ $s }}">{{ $s }}</option>@endforeach</select>
<button class="px-3 py-1 bg-gray-800 text-white rounded">Ubah status</button></form>@endif
</x-box>