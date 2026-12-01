<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\{Log,Storage};
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller {
    private function rules(?User $u = null): array {
        return [
            'name' => 'required|string|max:100',
            'email' => ['required','email','max:150', Rule::unique('users')->ignore($u?->id)],
            'password' => [$u ? 'nullable' : 'required', Password::defaults()],
            'role' => ['required', Rule::in(['admin','pegawai','customer'])],
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
    public function index() { return view('users.index', ['users' => User::latest()->paginate(15)]); }
    public function create() { return view('users.form', ['user' => new User]); }
    public function store(Request $r) {
        $d = $r->validate($this->rules());
        $u = new User(Arr::only($d, ['name','email','password']));
        $u->role = $d['role']; $u->is_active = $r->boolean('is_active');
        if ($r->hasFile('photo')) $u->photo = $r->file('photo')->store('photos', 'public');
        $u->save();
        Log::info('USER_DIBUAT', ['by'=>$r->user()->id, 'user'=>$u->id, 'role'=>$u->role]);
        return redirect()->route('users.index')->with('ok', 'User dibuat');
    }
    public function edit(User $user) { return view('users.form', compact('user')); }
    public function update(Request $r, User $user) {
        $d = $r->validate($this->rules($user));
        if ($user->id === $r->user()->id && ($d['role'] !== 'admin' || !$r->boolean('is_active')))
            return back()->withErrors('Tidak boleh menurunkan/menonaktifkan akun sendiri.');
        $user->fill(Arr::only($d, ['name','email']));
        if (!empty($d['password'])) $user->password = $d['password'];
        $user->role = $d['role']; $user->is_active = $r->boolean('is_active');
        if ($r->hasFile('photo')) {
            if ($user->photo) Storage::disk('public')->delete($user->photo);
            $user->photo = $r->file('photo')->store('photos', 'public');
        }
        $user->save();
        if ($user->wasChanged(['role','is_active','password']))
            \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $user->id)->delete();
        Log::info('USER_DIUBAH', ['by'=>$r->user()->id, 'user'=>$user->id, 'role'=>$user->role, 'aktif'=>$user->is_active]);
        return redirect()->route('users.index')->with('ok', 'User diperbarui');
    }
    public function destroy(Request $r, User $user) {
        if ($user->id === $r->user()->id) return back()->withErrors('Tidak bisa menghapus akun sendiri.');
        try { $user->delete(); } catch (QueryException $e) { return back()->withErrors('User punya transaksi, nonaktifkan saja.'); }
        if ($user->photo) Storage::disk('public')->delete($user->photo);
        Log::info('USER_DIHAPUS', ['by'=>$r->user()->id, 'user'=>$user->id]);
        return back()->with('ok', 'User dihapus');
    }
}