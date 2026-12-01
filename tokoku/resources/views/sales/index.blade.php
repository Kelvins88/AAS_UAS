<x-box>
<div class="flex justify-between mb-3"><h2 class="font-semibold text-lg">Penjualan</h2><a href="{{ route('sales.create') }}" class="px-3 py-1 bg-gray-800 text-white rounded">+ Penjualan Baru</a></div>
<table class="w-full text-sm"><tr class="text-left border-b"><th>Kode</th><th>Pelanggan</th><th>Tipe</th><th>Status</th><th>Bayar</th><th>Total</th><th></th></tr>
@foreach($items as $s)<tr class="border-b"><td>{{ $s->code }}</td><td>{{ $s->customer->name ?? 'Umum' }}</td><td>{{ $s->type }}</td><td>{{ $s->status }}</td><td>{{ $s->payment_status }}</td><td>{{ number_format($s->total,0,',','.') }}</td><td><a href="{{ route('sales.show',$s) }}" class="text-blue-600">Detail</a></td></tr>@endforeach</table>
{{ $items->links() }}
</x-box>