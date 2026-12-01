<x-box>
<h2 class="font-semibold text-lg mb-3">Laporan Penjualan</h2>
<form method="GET" action="{{ route('reports.index') }}" class="flex gap-2 mb-4">
<input type="date" name="from" value="{{ $d['from'] ?? '' }}" class="border rounded" required>
<input type="date" name="to" value="{{ $d['to'] ?? '' }}" class="border rounded" required>
<button class="px-3 py-1 bg-gray-800 text-white rounded">Tampilkan</button>
@if($sales !== null)<a href="{{ route('reports.pdf',$d) }}" class="px-3 py-1 bg-red-700 text-white rounded">Cetak PDF</a>@endif
</form>
@if($sales !== null)
<table class="w-full text-sm"><tr class="text-left border-b"><th>Tanggal</th><th>Kode</th><th>Pelanggan</th><th>Total</th></tr>
@foreach($sales as $s)<tr class="border-b"><td>{{ $s->created_at->format('d/m/Y') }}</td><td>{{ $s->code }}</td><td>{{ $s->customer->name ?? 'Umum' }}</td><td>{{ number_format($s->total,0,',','.') }}</td></tr>@endforeach</table>
<p class="font-bold mt-2">Total: Rp {{ number_format($sales->sum('total'),0,',','.') }}</p>
@endif
</x-box>