<x-box title="Pemesanan (PO) Saya" subtitle="Daftar pesanan dan status pembayarannya">
    <x-slot name="actions"><a href="{{ route('orders.create') }}" class="btn-primary">+ Buat PO</a></x-slot>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Kode</th><th>Tanggal</th><th>Status</th><th>Pembayaran</th><th class="num">Total</th><th></th></tr></thead>
        <tbody>
        @forelse($items as $s)
            <tr>
                <td class="font-mono text-xs">{{ $s->code }}</td>
                <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
                <td><x-status :value="$s->status" /></td>
                <td><x-status :value="$s->payment_status" /></td>
                <td class="num">Rp {{ number_format($s->total,0,',','.') }}</td>
                <td class="num"><a href="{{ route('orders.show',$s) }}" class="link">{{ $s->payment_status==='belum' && $s->status!=='batal' ? 'Bayar' : 'Detail' }}</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-8 text-center text-gray-400">Belum ada pesanan. <a href="{{ route('orders.create') }}" class="link">Buat PO pertama</a></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-box>
