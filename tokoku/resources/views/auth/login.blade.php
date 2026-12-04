<x-guest-layout>
    <h1 class="text-xl font-bold">Masuk</h1>
    <p class="mb-6 text-sm text-gray-500">Silakan masuk ke akun Anda.</p>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
        <div>
            <label class="label" for="email">Email</label>
            <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>
        <div>
            <label class="label" for="password">Password</label>
            <input id="password" class="input" type="password" name="password" required autocomplete="current-password">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-gray-600"><input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600"> Ingat saya</label>
        <button class="btn-primary w-full">Masuk</button>
    </form>
    <p class="mt-6 text-center text-sm text-gray-500">Belum punya akun? <a href="{{ route('register') }}" class="link">Daftar sebagai customer</a></p>
    @if (Route::has('password.request'))<p class="mt-2 text-center"><a href="{{ route('password.request') }}" class="text-xs text-gray-400 hover:text-gray-600">Lupa password?</a></p>@endif
</x-guest-layout>
