<x-box>
<h2 class="font-semibold text-lg mb-3">Penjualan Baru</h2>
<form method="POST" action="{{ route('sales.store') }}" class="space-y-3">@csrf
<select name="customer_id" class="border rounded"><option value="">Pelanggan umum</option>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
<select name="method" class="border rounded"><option value="tunai">tunai</option><option value="transfer">transfer</option><option value="qris">qris</option></select>
@include('_items')
<button class="px-4 py-2 bg-gray-800 text-white rounded">Simpan & Bayar</button>
</form>
</x-box>