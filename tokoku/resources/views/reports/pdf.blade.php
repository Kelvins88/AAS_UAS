<html><head><meta charset="utf-8"><style>body{font-family:sans-serif;font-size:12px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #444;padding:4px;text-align:left}</style></head><body>
<h2>Laporan Penjualan</h2><p>Periode: {{ $d['from'] }} s/d {{ $d['to'] }}</p>
<table><tr><th>Tanggal</th><th>Kode</th><th>Pelanggan</th><th>Total (Rp)</th></tr>
@foreach($sales as $s)<tr><td>{{ $s->created_at->format('d/m/Y') }}</td><td>{{ $s->code }}</td><td>{{ $s->customer->name ?? 'Umum' }}</td><td>{{ number_format($s->total,0,',','.') }}</td></tr>@endforeach
<tr><th colspan="3">TOTAL</th><th>{{ number_format($sales->sum('total'),0,',','.') }}</th></tr></table>
<p>Dicetak: {{ now()->format('d/m/Y H:i') }}</p></body></html>