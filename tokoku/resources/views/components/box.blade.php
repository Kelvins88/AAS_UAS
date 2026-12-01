<x-app-layout>
<div class="max-w-6xl mx-auto p-6 mt-6 bg-white shadow sm:rounded-lg">
    @if(session('ok'))<div class="mb-3 p-2 bg-green-100 text-green-800 rounded">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="mb-3 p-2 bg-red-100 text-red-800 rounded">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    {{ $slot }}
</div>
</x-app-layout>