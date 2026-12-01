<x-box>
<h2 class="font-semibold text-lg mb-3">Foto Profil</h2>
@if(auth()->user()->photo)<img src="{{ asset('storage/'.auth()->user()->photo) }}" class="h-24 w-24 rounded-full object-cover mb-3">@endif
<form method="POST" action="{{ route('photo.update') }}" enctype="multipart/form-data" class="space-y-2">@csrf
<input type="file" name="photo" accept="image/png,image/jpeg" required>
<button class="px-3 py-1 bg-gray-800 text-white rounded">Upload</button></form>
</x-box>