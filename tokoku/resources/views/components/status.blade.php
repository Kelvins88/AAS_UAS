@props(['value'])
@php
$map = [
    'lunas' => 'badge-green', 'diterima' => 'badge-green', 'selesai' => 'badge-green', 'aktif' => 'badge-green',
    'menunggu' => 'badge-yellow', 'pending' => 'badge-yellow', 'diproses' => 'badge-blue',
    'belum' => 'badge-red', 'ditolak' => 'badge-red', 'batal' => 'badge-red', 'nonaktif' => 'badge-red',
    'admin' => 'badge-indigo', 'pegawai' => 'badge-blue', 'customer' => 'badge-gray',
    'po' => 'badge-indigo', 'langsung' => 'badge-gray',
];
$labels = ['po' => 'PO', 'belum' => 'belum bayar'];
@endphp
<span class="{{ $map[$value] ?? 'badge-gray' }}">{{ $labels[$value] ?? $value }}</span>
