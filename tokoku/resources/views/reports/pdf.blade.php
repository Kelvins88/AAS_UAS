<html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#222}
h1{font-size:18px;margin:0}.sub{color:#666;margin:2px 0 14px}
table{width:100%;border-collapse:collapse}th{background:#eef2ff;text-align:left}
th,td{border:1px solid #bbb;padding:5px 6px}.r{text-align:right}.tot td{font-weight:bold;background:#f5f5f5}
.foot{margin-top:24px;color:#666;font-size:10px}
</style></head><body>
<h1>{{ config('app.name') }} — Laporan Penjualan</h1>
<p class="sub">Periode {{ \Carbon\Carbon::parse($d['from'])->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($d['to'])->format('d/m/Y') }}</p>
<table>
<tr><th>No</th><th>Tanggal</th><th>Kode</th><th>Pelanggan</th><th>Tipe</th><th class="r">Total (Rp)</th></tr>
@foreach($sales as $s)
<tr><td>{{ $loop->iteration }}</td><td>{{ $s->created_at->format('d/m/Y') }}</td><td>{{ $s->code }}</td><td>{{ $s->customer->name ?? 'Umum' }}</td><td>{{ strtoupper($s->type) }}</td><td class="r">{{ number_format($s->total,0,',','.') }}</td></tr>
@endforeach
<tr class="tot"><td colspan="5">TOTAL ({{ $sales->count() }} transaksi)</td><td class="r">{{ number_format($sales->sum('total'),0,',','.') }}</td></tr>
</table>
<p class="foot">Dicetak oleh {{ auth()->user()->name }} pada {{ now()->format('d/m/Y H:i') }}</p>
</body></html>
