<x-box>
<form method="POST" enctype="multipart/form-data" action="{{ $user->exists ? route('users.update',$user) : route('users.store') }}" class="space-y-3 max-w-xl">
@csrf @if($user->exists) @method('PUT') @endif
<input name="name" value="{{ old('name',$user->name) }}" placeholder="Nama" class="w-full border rounded" required>
<input name="email" type="email" value="{{ old('email',$user->email) }}" placeholder="Email" class="w-full border rounded" required>
<input name="password" type="password" placeholder="Password {{ $user->exists ? '(kosongkan jika tidak diganti)' : '' }}" class="w-full border rounded">
<select name="role" class="w-full border rounded">@foreach(['admin','pegawai','customer'] as $r)<option value="{{ $r }}" @selected(old('role',$user->role)===$r)>{{ $r }}</option>@endforeach</select>
<label class="block"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$user->is_active ?? true))> Aktif</label>
<input type="file" name="photo" accept="image/png,image/jpeg">
<button class="px-4 py-2 bg-gray-800 text-white rounded">Simpan</button>
</form>
</x-box>