<x-box>
<div class="flex justify-between mb-3"><h2 class="font-semibold text-lg">Pembelian</h2><a href="{{ route('purchases.create') }}" class="px-3 py-1 bg-gray-800 text-white rounded">+ Pembelian Baru</a></div>
<table class="w-full text-sm"><tr class="text-left border-b"><th>Tanggal</th><th>Supplier</th><th>Petugas</th><th>Total</th></tr>
@foreach($items as $p)<tr class="border-b"><td>{{ $p->created_at->format('d/m/Y H:i') }}</td><td>{{ $p->supplier }}</td><td>{{ $p->user->name }}</td><td>Rp {{ number_format($p->total,0,',','.') }}</td></tr>@endforeach</table>
{{ $items->links() }}
</x-box>