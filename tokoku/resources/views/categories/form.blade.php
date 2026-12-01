<x-box>
<form method="POST" action="{{ $item->exists ? route('categories.update',$item) : route('categories.store') }}" class="space-y-3 max-w-md">
@csrf @if($item->exists) @method('PUT') @endif
<input name="name" value="{{ old('name',$item->name) }}" placeholder="Nama kategori" class="w-full border rounded" required>
<button class="px-4 py-2 bg-gray-800 text-white rounded">Simpan</button>
</form>
</x-box>