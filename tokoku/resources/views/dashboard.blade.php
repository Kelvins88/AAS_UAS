<x-box :title="'Halo, '.auth()->user()->name" subtitle="Ringkasan aktivitas toko hari ini">
    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-5">
        @foreach($stats as $label => $n)
            <div class="card">
                <div class="text-sm text-gray-500">{{ $label }}</div>
                <div class="mt-1 whitespace-nowrap text-2xl font-bold text-gray-800">{{ $n }}</div>
            </div>
        @endforeach
    </div>

    <div class="card mt-6">
        <h2 class="mb-3 font-semibold text-gray-800">Akses cepat</h2>
        <div class="flex flex-wrap gap-2">
            @if(auth()->user()->isStaff())
                <a href="{{ route('sales.create') }}" class="btn-primary">+ Penjualan baru</a>
                <a href="{{ route('purchases.create') }}" class="btn-light">+ Pembelian baru</a>
                <a href="{{ route('products.create') }}" class="btn-light">+ Barang</a>
                <a href="{{ route('reports.index') }}" class="btn-light">Laporan penjualan</a>
            @else
                <a href="{{ route('orders.create') }}" class="btn-primary">+ Buat pemesanan (PO)</a>
                <a href="{{ route('orders.index') }}" class="btn-light">Lihat pesanan saya</a>
            @endif
            <a href="{{ route('profile.edit') }}" class="btn-light">Profil &amp; foto</a>
        </div>
    </div>
</x-box>
