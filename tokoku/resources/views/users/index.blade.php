<x-box>
<div class="flex justify-between mb-3"><h2 class="font-semibold text-lg">User</h2><a href="{{ route('users.create') }}" class="px-3 py-1 bg-gray-800 text-white rounded">+ Tambah</a></div>
<table class="w-full text-sm"><tr class="text-left border-b"><th>Foto</th><th>Nama</th><th>Email</th><th>Role</th><th>Aktif</th><th></th></tr>
@foreach($users as $u)<tr class="border-b">
<td>@if($u->photo)<img src="{{ asset('storage/'.$u->photo) }}" class="h-10 w-10 rounded-full object-cover">@endif</td>
<td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role }}</td><td>{{ $u->is_active ? 'Ya' : 'Tidak' }}</td>
<td class="text-right"><a href="{{ route('users.edit',$u) }}" class="text-blue-600">Edit</a>
<form method="POST" action="{{ route('users.destroy',$u) }}" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form></td></tr>@endforeach</table>
{{ $users->links() }}
</x-box>