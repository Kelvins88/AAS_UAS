<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller {
   
    public function edit() { return redirect()->route('profile.edit'); }

    public function update(Request $r) {
        $r->validate(['photo' => 'required|image|mimes:jpg,jpeg,png|max:2048|dimensions:max_width=4000,max_height=4000']);
        $u = $r->user();
        if ($u->photo) Storage::disk('public')->delete($u->photo);
        $u->photo = $r->file('photo')->store('photos', 'public');
        $u->save();
        return back()->with('ok', 'Foto profil diperbarui');
    }
}
