@props(['title' => null, 'subtitle' => null])
<x-app-layout>
    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6">
        @if($title || isset($actions))
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                @if($title)<h1 class="page-title">{{ $title }}</h1>@endif
                @if($subtitle)<p class="page-sub">{{ $subtitle }}</p>@endif
            </div>
            @isset($actions)<div class="flex flex-wrap gap-2">{{ $actions }}</div>@endisset
        </div>
        @endif
        @if(session('ok'))<div class="alert-ok">{{ session('ok') }}</div>@endif
        @if($errors->any())<div class="alert-err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
        {{ $slot }}
    </div>
</x-app-layout>
