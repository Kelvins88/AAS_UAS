<x-box :title="$item->exists ? 'Edit Kategori' : 'Tambah Kategori'">
    <form method="POST" action="{{ $item->exists ? route('categories.update',$item) : route('categories.store') }}" class="card max-w-lg space-y-4">
        @csrf @if($item->exists) @method('PUT') @endif
        <div>
            <label class="label" for="name">Nama kategori</label>
            <input id="name" name="name" value="{{ old('name',$item->name) }}" maxlength="80" class="input" required autofocus>
        </div>
        <div class="flex gap-2">
            <button class="btn-primary">Simpan</button>
            <a href="{{ route('categories.index') }}" class="btn-light">Batal</a>
        </div>
    </form>
</x-box>
