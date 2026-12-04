<x-box title="Pembelian" subtitle="Pembelian barang dari supplier (menambah stok)">
    <x-slot name="actions"><a href="{{ route('purchases.create') }}" class="btn-primary">+ Pembelian baru</a></x-slot>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Tanggal</th><th>Supplier</th><th>Petugas</th><th class="num">Total</th></tr></thead>
        <tbody>
        @forelse($items as $p)
            <tr><td>{{ $p->created_at->format('d/m/Y H:i') }}</td><td class="font-medium">{{ $p->supplier }}</td><td>{{ $p->user->name }}</td><td class="num">Rp {{ number_format($p->total,0,',','.') }}</td></tr>
        @empty
            <tr><td colspan="4" class="py-8 text-center text-gray-400">Belum ada pembelian.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-box>
