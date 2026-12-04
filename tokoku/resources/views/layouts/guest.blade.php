<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TokoKu') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center bg-gradient-to-br from-indigo-600 to-indigo-900 px-4 py-10">
        <a href="/" class="mb-6 flex items-center gap-2 text-white">
            <x-application-logo class="h-10 w-10" />
            <span class="text-2xl font-bold">{{ config('app.name') }}</span>
        </a>
        <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl">
            {{ $slot }}
        </div>
        <p class="mt-6 text-xs text-indigo-200">Sistem Penjualan &amp; Pembelian</p>
    </div>
</body>
</html>
