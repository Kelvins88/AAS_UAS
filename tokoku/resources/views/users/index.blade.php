<x-box title="User" subtitle="Kelola akun administrator, pegawai dan customer">
    <x-slot name="actions"><a href="{{ route('users.create') }}" class="btn-primary">+ Tambah user</a></x-slot>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>User</th><th>Email</th><th>Role</th><th>Status</th><th class="num">Aksi</th></tr></thead>
        <tbody>
        @foreach($users as $u)
            <tr>
                <td><div class="flex items-center gap-3"><x-avatar :user="$u" /><span class="font-medium">{{ $u->name }}</span></div></td>
                <td>{{ $u->email }}</td>
                <td><x-status :value="$u->role" /></td>
                <td><x-status :value="$u->is_active ? 'aktif' : 'nonaktif'" /></td>
                <td class="num">
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('users.edit',$u) }}" class="link">Edit</a>
                        @if($u->id !== auth()->id())
                        <form method="POST" action="{{ route('users.destroy',$u) }}" data-confirm="Hapus user {{ $u->name }}?">@csrf @method('DELETE')<button class="link-danger">Hapus</button></form>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</x-box>
