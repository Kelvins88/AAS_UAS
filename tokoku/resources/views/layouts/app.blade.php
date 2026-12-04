<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TokoKu') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans text-gray-900 antialiased">
    <div class="min-h-screen">
        @include('layouts.navigation')
        @isset($header)
            <header class="border-b bg-white"><div class="mx-auto max-w-6xl px-4 py-5 sm:px-6">{{ $header }}</div></header>
        @endisset
        <main>{{ $slot }}</main>
        <footer class="py-6 text-center text-xs text-gray-400">&copy; {{ date('Y') }} {{ config('app.name') }}</footer>
    </div>
</body>
</html>
