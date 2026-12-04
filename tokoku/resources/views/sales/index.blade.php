<x-box title="Penjualan" subtitle="Penjualan langsung (kasir) dan pemesanan (PO) customer">
    <x-slot name="actions"><a href="{{ route('sales.create') }}" class="btn-primary">+ Penjualan baru</a></x-slot>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Tipe</th><th>Status</th><th>Pembayaran</th><th class="num">Total</th><th></th></tr></thead>
        <tbody>
        @forelse($items as $s)
            <tr>
                <td class="font-mono text-xs">{{ $s->code }}</td>
                <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $s->customer->name ?? 'Umum' }}</td>
                <td><x-status :value="$s->type" /></td>
                <td><x-status :value="$s->status" /></td>
                <td><x-status :value="$s->payment_status" /></td>
                <td class="num">Rp {{ number_format($s->total,0,',','.') }}</td>
                <td class="num"><a href="{{ route('sales.show',$s) }}" class="link">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="8" class="py-8 text-center text-gray-400">Belum ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-box>
