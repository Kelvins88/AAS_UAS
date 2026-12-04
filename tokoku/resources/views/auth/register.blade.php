<x-guest-layout>
    <h1 class="text-xl font-bold">Daftar akun</h1>
    <p class="mb-6 text-sm text-gray-500">Akun baru otomatis terdaftar sebagai customer.</p>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">@csrf
        <div><label class="label" for="name">Nama</label><input id="name" class="input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"><x-input-error :messages="$errors->get('name')" class="mt-1" /></div>
        <div><label class="label" for="email">Email</label><input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"><x-input-error :messages="$errors->get('email')" class="mt-1" /></div>
        <div><label class="label" for="password">Password</label><input id="password" class="input" type="password" name="password" required autocomplete="new-password"><p class="hint">Min. 8 karakter, kombinasi huruf &amp; angka.</p><x-input-error :messages="$errors->get('password')" class="mt-1" /></div>
        <div><label class="label" for="password_confirmation">Ulangi password</label><input id="password_confirmation" class="input" type="password" name="password_confirmation" required autocomplete="new-password"></div>
        <button class="btn-primary w-full">Daftar</button>
    </form>
    <p class="mt-6 text-center text-sm text-gray-500">Sudah punya akun? <a href="{{ route('login') }}" class="link">Masuk</a></p>
</x-guest-layout>
