<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller {
    public function index() { return view('categories.index', ['items' => Category::withCount('products')->orderBy('name')->get()]); }
    public function create() { return view('categories.form', ['item' => new Category]); }
    public function store(Request $r) {
        Category::create($r->validate(['name' => 'required|string|max:80|unique:categories']));
        return redirect()->route('categories.index')->with('ok', 'Tersimpan');
    }
    public function edit(Category $category) { return view('categories.form', ['item' => $category]); }
    public function update(Request $r, Category $category) {
        $category->update($r->validate(['name' => ['required','string','max:80', Rule::unique('categories')->ignore($category->id)]]));
        return redirect()->route('categories.index')->with('ok', 'Diperbarui');
    }
    public function destroy(Category $category) {
        if ($category->products()->exists()) return back()->withErrors('Kategori masih dipakai barang.');
        $category->delete();
        return back()->with('ok', 'Dihapus');
    }
}