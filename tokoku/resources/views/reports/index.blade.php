<x-box title="Laporan Penjualan" subtitle="Hanya transaksi lunas dan tidak dibatalkan">
    <form method="GET" action="{{ route('reports.index') }}" class="card mb-5 flex flex-wrap items-end gap-3">
        <div><label class="label" for="from">Dari tanggal</label><input id="from" type="date" name="from" value="{{ $d['from'] ?? now()->startOfMonth()->toDateString() }}" class="input" required></div>
        <div><label class="label" for="to">Sampai tanggal</label><input id="to" type="date" name="to" value="{{ $d['to'] ?? now()->toDateString() }}" class="input" required></div>
        <button class="btn-primary">Tampilkan</button>
        @if($sales !== null)<a href="{{ route('reports.pdf',$d) }}" class="btn-danger">Cetak PDF</a>@endif
    </form>
    @if($sales !== null)
    <div class="mb-4 grid grid-cols-2 gap-4 md:grid-cols-3">
        <div class="card"><div class="text-sm text-gray-500">Jumlah transaksi</div><div class="text-2xl font-bold">{{ $sales->count() }}</div></div>
        <div class="card"><div class="text-sm text-gray-500">Total penjualan</div><div class="text-2xl font-bold">Rp {{ number_format($sales->sum('total'),0,',','.') }}</div></div>
    </div>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Tanggal</th><th>Kode</th><th>Pelanggan</th><th>Tipe</th><th class="num">Total</th></tr></thead>
        <tbody>
        @forelse($sales as $s)
            <tr><td>{{ $s->created_at->format('d/m/Y') }}</td><td class="font-mono text-xs">{{ $s->code }}</td><td>{{ $s->customer->name ?? 'Umum' }}</td><td><x-status :value="$s->type" /></td><td class="num">Rp {{ number_format($s->total,0,',','.') }}</td></tr>
        @empty
            <tr><td colspan="5" class="py-8 text-center text-gray-400">Tidak ada transaksi pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    @endif
</x-box>
