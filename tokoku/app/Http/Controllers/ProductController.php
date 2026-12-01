<?php
namespace App\Http\Controllers;
use App\Models\{Category,Product};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller {
    private function rules(): array {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:120',
            'price' => 'required|integer|min:0|max:100000000',
            'buy_price' => 'required|integer|min:0|max:100000000',
            'stock' => 'required|integer|min:0|max:1000000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
    public function index() { return view('products.index', ['items' => Product::with('category')->orderBy('name')->paginate(15)]); }
    public function create() { return view('products.form', ['item' => new Product, 'cats' => Category::orderBy('name')->get()]); }
    public function store(Request $r) {
        $d = $r->validate($this->rules());
        if ($r->hasFile('image')) $d['image'] = $r->file('image')->store('products', 'public');
        Product::create($d);
        return redirect()->route('products.index')->with('ok', 'Barang tersimpan');
    }
    public function edit(Product $product) { return view('products.form', ['item' => $product, 'cats' => Category::orderBy('name')->get()]); }
    public function update(Request $r, Product $product) {
        $d = $r->validate($this->rules());
        if ($r->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $d['image'] = $r->file('image')->store('products', 'public');
        }
        $product->update($d);
        return redirect()->route('products.index')->with('ok', 'Barang diperbarui');
    }
    public function destroy(Product $product) {
        try { $product->delete(); } catch (QueryException $e) { return back()->withErrors('Barang sudah dipakai transaksi, tidak bisa dihapus.'); }
        if ($product->image) Storage::disk('public')->delete($product->image);
        return back()->with('ok', 'Barang dihapus');
    }
}