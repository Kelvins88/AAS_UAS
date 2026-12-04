@props(['user', 'size' => 'h-9 w-9'])
@if($user->photo)
<img src="{{ asset('storage/'.$user->photo) }}" alt="" {{ $attributes->merge(['class' => "$size rounded-full object-cover ring-2 ring-white"]) }}>
@else
<span {{ $attributes->merge(['class' => "$size inline-flex items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700"]) }}>{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
@endif
