@php
    $u = auth()->user();
    $menu = [['dashboard', 'Dashboard', 'dashboard']];
    if ($u->role === 'admin') $menu[] = ['users.index', 'User', 'users.*'];
    if ($u->isStaff()) {
        array_push($menu,
            ['categories.index', 'Kategori', 'categories.*'],
            ['products.index', 'Barang', 'products.*'],
            ['purchases.index', 'Pembelian', 'purchases.*'],
            ['sales.index', 'Penjualan', 'sales.*'],
            ['reports.index', 'Laporan', 'reports.*']);
    } else {
        $menu[] = ['orders.index', 'Pemesanan (PO)', 'orders.*'];
    }
@endphp
<nav class="sticky top-0 z-40 border-b border-gray-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-indigo-700">
            <x-application-logo class="h-7 w-7" />
            <span class="text-lg">{{ config('app.name') }}</span>
        </a>

        <div class="hidden flex-1 items-center gap-1 lg:flex">
            @foreach($menu as [$route, $label, $pattern])
                <a href="{{ route($route) }}"
                   class="rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs($pattern) ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">{{ $label }}</a>
            @endforeach
        </div>

        <details class="relative hidden lg:block">
            <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg px-2 py-1 hover:bg-gray-100">
                <x-avatar :user="$u" />
                <span class="text-left leading-tight">
                    <span class="block text-sm font-semibold">{{ $u->name }}</span>
                    <span class="block text-xs capitalize text-gray-500">{{ $u->role }}</span>
                </span>
            </summary>
            <div class="absolute right-0 mt-2 w-48 rounded-lg border bg-white py-1 shadow-lg">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">Profil &amp; Foto</a>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="block w-full px-4 py-2 text-left text-sm text-rose-600 hover:bg-gray-50">Keluar</button>
                </form>
            </div>
        </details>

        {{-- Menu mobile --}}
        <details class="lg:hidden">
            <summary class="cursor-pointer list-none rounded-lg p-2 text-gray-600 hover:bg-gray-100" aria-label="Menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </summary>
            <div class="absolute inset-x-0 top-16 border-b bg-white px-4 pb-4 shadow-lg">
                <div class="flex items-center gap-3 border-b py-3">
                    <x-avatar :user="$u" />
                    <div><div class="text-sm font-semibold">{{ $u->name }}</div><div class="text-xs capitalize text-gray-500">{{ $u->role }}</div></div>
                </div>
                @foreach($menu as [$route, $label, $pattern])
                    <a href="{{ route($route) }}" class="block rounded-lg px-3 py-2 text-sm {{ request()->routeIs($pattern) ? 'bg-indigo-50 font-semibold text-indigo-700' : 'text-gray-700' }}">{{ $label }}</a>
                @endforeach
                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700">Profil &amp; Foto</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full rounded-lg px-3 py-2 text-left text-sm text-rose-600">Keluar</button></form>
            </div>
        </details>
    </div>
</nav>
