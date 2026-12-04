<x-box title="Buat Pemesanan (PO)" subtitle="Isi jumlah barang yang ingin dipesan">
    <form method="POST" action="{{ route('orders.store') }}" class="space-y-4">@csrf
        @include('_items')
        <div class="flex gap-2"><button class="btn-primary">Kirim PO</button><a href="{{ route('orders.index') }}" class="btn-light">Batal</a></div>
    </form>
</x-box>
