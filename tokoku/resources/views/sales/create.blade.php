<x-box title="Penjualan Baru" subtitle="Transaksi kasir — langsung tercatat lunas">
    <form method="POST" action="{{ route('sales.store') }}" class="space-y-4">@csrf
        <div class="card grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="customer_id">Pelanggan</label>
                <select id="customer_id" name="customer_id" class="input"><option value="">Pelanggan umum</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>{{ $c->name }}</option>@endforeach</select>
            </div>
            <div>
                <label class="label" for="method">Metode pembayaran</label>
                <select id="method" name="method" class="input">@foreach(['tunai'=>'Tunai','transfer'=>'Transfer bank','qris'=>'QRIS'] as $v=>$l)<option value="{{ $v }}" @selected(old('method')===$v)>{{ $l }}</option>@endforeach</select>
            </div>
        </div>
        @include('_items')
        <div class="flex gap-2"><button class="btn-primary">Simpan &amp; bayar</button><a href="{{ route('sales.index') }}" class="btn-light">Batal</a></div>
    </form>
</x-box>
