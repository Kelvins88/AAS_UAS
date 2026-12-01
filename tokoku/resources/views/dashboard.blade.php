<x-box>
<h2 class="text-xl font-semibold mb-4">Halo, {{ auth()->user()->name }} ({{ auth()->user()->role }})</h2>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
@foreach($stats as $label => $n)<div class="p-4 border rounded"><div class="text-gray-500 text-sm">{{ $label }}</div><div class="text-2xl font-bold">{{ $n }}</div></div>@endforeach
</div>
</x-box>