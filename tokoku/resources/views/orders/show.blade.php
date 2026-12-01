<x-box>
<h2 class="font-semibold text-lg mb-2">{{ $sale->code }}</h2>
<p class="text-sm mb-3">Status: {{ $sale->status }} | Pembayaran: {{ $sale->payment_status }}</p>
@include('_sale_items')
@foreach($sale->payments as $p)<div class="text-sm border-b py-1">{{ $p->method }} • {{ $p->status }}</div>@endforeach
@if($sale->payment_status==='belum' && $sale->status!=='batal')
<form method="POST" action="{{ route('orders.pay',$sale) }}" enctype="multipart/form-data" class="mt-4 space-y-2">@csrf
<select name="method" class="border rounded"><option value="transfer">transfer</option><option value="qris">qris</option></select>
<input type="file" name="proof" accept="image/png,image/jpeg" required>
<button class="px-3 py-1 bg-gray-800 text-white rounded">Kirim bukti bayar</button></form>
@endif
</x-box>