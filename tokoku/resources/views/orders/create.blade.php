<x-box>
<h2 class="font-semibold text-lg mb-3">Buat Pemesanan (PO)</h2>
<form method="POST" action="{{ route('orders.store') }}" class="space-y-3">@csrf
@include('_items')
<button class="px-4 py-2 bg-gray-800 text-white rounded">Kirim PO</button>
</form>
</x-box>