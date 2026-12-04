<x-box :title="$user->exists ? 'Edit User' : 'Tambah User'">
    <form method="POST" enctype="multipart/form-data" action="{{ $user->exists ? route('users.update',$user) : route('users.store') }}" class="card grid max-w-3xl gap-5 md:grid-cols-3">
        @csrf @if($user->exists) @method('PUT') @endif
        <div class="space-y-4 md:col-span-2">
            <div><label class="label" for="name">Nama</label><input id="name" name="name" value="{{ old('name',$user->name) }}" class="input" required></div>
            <div><label class="label" for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email',$user->email) }}" class="input" required></div>
            <div>
                <label class="label" for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" class="input" @required(!$user->exists)>
                <p class="hint">Min. 8 karakter, huruf &amp; angka.@if($user->exists) Kosongkan jika tidak diganti.@endif</p>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="label" for="role">Role</label>
                    <select id="role" name="role" class="input">@foreach(['admin'=>'Administrator','pegawai'=>'Pegawai','customer'=>'Customer'] as $r => $l)<option value="{{ $r }}" @selected(old('role',$user->role ?? 'customer')===$r)>{{ $l }}</option>@endforeach</select>
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-indigo-600" @checked(old('is_active',$user->is_active ?? true))> Akun aktif</label>
                </div>
            </div>
        </div>
        <div>
            <label class="label">Foto profil</label>
            <img id="img-preview" src="{{ $user->photo ? asset('storage/'.$user->photo) : '' }}" alt="" class="{{ $user->photo ? '' : 'hidden' }} mb-3 aspect-square w-full rounded-full border object-cover">
            <input type="file" name="photo" accept="image/png,image/jpeg" data-preview="img-preview" class="input-file">
            <p class="hint">JPG/PNG, maks. 2 MB</p>
        </div>
        <div class="flex gap-2 md:col-span-3">
            <button class="btn-primary">Simpan</button>
            <a href="{{ route('users.index') }}" class="btn-light">Batal</a>
        </div>
    </form>
</x-box>
