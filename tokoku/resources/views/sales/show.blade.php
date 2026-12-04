<x-box :title="'Transaksi '.$sale->code" :subtitle="$sale->created_at->format('d/m/Y H:i').' • Pelanggan: '.($sale->customer->name ?? 'Umum')">
    <x-slot name="actions"><a href="{{ route('sales.index') }}" class="btn-light">&larr; Kembali</a></x-slot>
    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        <span>Tipe: <x-status :value="$sale->type" /></span>
        <span>Status: <x-status :value="$sale->status" /></span>
        <span>Pembayaran: <x-status :value="$sale->payment_status" /></span>
    </div>
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">@include('_sale_items')</div>
        <div class="space-y-4">
            <div class="card">
                <h3 class="mb-3 font-semibold">Pembayaran</h3>
                @forelse($sale->payments as $p)
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b py-2 text-sm last:border-0">
                        <span class="uppercase">{{ $p->method }} <x-status :value="$p->status" /></span>
                        <span class="flex gap-3">
                            @if($p->proof)<a href="{{ route('payments.proof',$p) }}" target="_blank" rel="noopener" class="link">Lihat bukti</a>@endif
                        </span>
                    </div>
                    @if($p->status==='menunggu')
                        <form method="POST" action="{{ route('payments.verify',$p) }}" class="mt-2 flex gap-2">@csrf @method('PATCH')
                            <button name="action" value="terima" class="btn-success btn-sm">Terima</button>
                            <button name="action" value="tolak" class="btn-danger btn-sm">Tolak</button>
                        </form>
                    @endif
                @empty
                    <p class="text-sm text-gray-400">Belum ada pembayaran.</p>
                @endforelse
                @if($sale->payment_status==='belum' && $sale->status!=='batal')
                    <form method="POST" action="{{ route('sales.cash',$sale) }}" class="mt-3" data-confirm="Catat pembayaran tunai Rp {{ number_format($sale->total,0,',','.') }}?">@csrf<button class="btn-success w-full">Catat bayar tunai</button></form>
                @endif
            </div>
            @if($sale->status!=='batal')
            <form method="POST" action="{{ route('sales.status',$sale) }}" class="card space-y-3">@csrf @method('PATCH')
                <h3 class="font-semibold">Ubah status pesanan</h3>
                <select name="status" class="input">@foreach(['diproses','selesai','batal'] as $s)<option value="{{ $s }}" @selected($sale->status===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
                <button class="btn-primary w-full">Simpan status</button>
                <p class="hint">Status "batal" mengembalikan stok barang.</p>
            </form>
            @endif
        </div>
    </div>
</x-box>
