<x-box :title="'Pesanan '.$sale->code" :subtitle="$sale->created_at->format('d/m/Y H:i')">
    <x-slot name="actions"><a href="{{ route('orders.index') }}" class="btn-light">&larr; Kembali</a></x-slot>
    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        <span>Status: <x-status :value="$sale->status" /></span>
        <span>Pembayaran: <x-status :value="$sale->payment_status" /></span>
    </div>
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">@include('_sale_items')</div>
        <div class="space-y-4">
            <div class="card">
                <h3 class="mb-2 font-semibold">Riwayat pembayaran</h3>
                @forelse($sale->payments as $p)
                    <div class="flex justify-between border-b py-2 text-sm last:border-0"><span class="uppercase">{{ $p->method }}</span><x-status :value="$p->status" /></div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada pembayaran.</p>
                @endforelse
            </div>
            @if($sale->payment_status==='belum' && $sale->status!=='batal')
            <form method="POST" action="{{ route('orders.pay',$sale) }}" enctype="multipart/form-data" class="card space-y-3">@csrf
                <h3 class="font-semibold">Bayar pesanan</h3>
                <div class="rounded-lg bg-indigo-50 p-3 text-sm text-indigo-800">
                    Transfer <strong>Rp {{ number_format($sale->total,0,',','.') }}</strong> ke rekening toko (contoh: BCA 123-456-7890), atau scan QRIS di kasir, lalu unggah bukti.
                </div>
                <div><label class="label" for="method">Metode</label><select id="method" name="method" class="input"><option value="transfer">Transfer bank</option><option value="qris">QRIS</option></select></div>
                <div><label class="label">Bukti pembayaran</label><input type="file" name="proof" accept="image/png,image/jpeg" class="input-file" required><p class="hint">JPG/PNG, maks. 2 MB</p></div>
                <button class="btn-primary w-full">Kirim bukti bayar</button>
            </form>
            @elseif($sale->payment_status==='menunggu')
                <div class="alert-ok">Bukti pembayaran sedang diverifikasi oleh pegawai.</div>
            @endif
        </div>
    </div>
</x-box>
