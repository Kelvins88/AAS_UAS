<x-box title="Profil Saya" subtitle="Foto profil, data akun dan password">
    @if(session('status') === 'profile-updated')<div class="alert-ok">Profil tersimpan.</div>@endif
    @if(session('status') === 'password-updated')<div class="alert-ok">Password diperbarui.</div>@endif
    <div class="grid gap-6 lg:grid-cols-3">
        <form method="POST" action="{{ route('photo.update') }}" enctype="multipart/form-data" class="card space-y-3 text-center">@csrf
            <h2 class="text-left font-semibold">Foto profil</h2>
            <img id="photo-preview" src="{{ $user->photo ? asset('storage/'.$user->photo) : '' }}" alt="" class="{{ $user->photo ? '' : 'hidden' }} mx-auto h-32 w-32 rounded-full object-cover ring-4 ring-indigo-50">
            @unless($user->photo)<x-avatar :user="$user" size="h-32 w-32" class="mx-auto text-4xl" />@endunless
            <input type="file" name="photo" accept="image/png,image/jpeg" data-preview="photo-preview" class="input-file" required>
            <p class="hint">JPG/PNG, maks. 2 MB</p>
            <button class="btn-primary w-full">Upload foto</button>
        </form>

        <form method="POST" action="{{ route('profile.update') }}" class="card space-y-4">@csrf @method('patch')
            <h2 class="font-semibold">Data akun</h2>
            <div><label class="label" for="name">Nama</label><input id="name" name="name" value="{{ old('name',$user->name) }}" class="input" required autocomplete="name"></div>
            <div><label class="label" for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email',$user->email) }}" class="input" required autocomplete="username"></div>
            <div class="text-sm text-gray-500">Role: <x-status :value="$user->role" /></div>
            <button class="btn-primary">Simpan</button>
        </form>

        <form method="POST" action="{{ route('password.update') }}" class="card space-y-4">@csrf @method('put')
            <h2 class="font-semibold">Ganti password</h2>
            <div><label class="label" for="current_password">Password saat ini</label><input id="current_password" name="current_password" type="password" class="input" autocomplete="current-password"><x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1" /></div>
            <div><label class="label" for="password">Password baru</label><input id="password" name="password" type="password" class="input" autocomplete="new-password"><x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1" /></div>
            <div><label class="label" for="password_confirmation">Ulangi password baru</label><input id="password_confirmation" name="password_confirmation" type="password" class="input" autocomplete="new-password"><x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1" /></div>
            <button class="btn-primary">Ganti password</button>
        </form>
    </div>
</x-box>
