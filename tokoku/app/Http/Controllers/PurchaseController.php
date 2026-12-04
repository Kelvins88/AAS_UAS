<?php
namespace App\Http\Controllers;
use App\Models\{Product,Purchase};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller {
    public function index() { return view('purchases.index', ['items' => Purchase::with('user')->latest()->paginate(15)]); }
    public function create() { return view('purchases.create', ['products' => Product::orderBy('name')->get()]); }
    public function store(Request $r) {
        $d = $r->validate([
            'supplier' => 'required|string|max:100',
            'items' => 'required|array',
            'items.*.qty' => 'nullable|integer|min:0|max:100000',
            'items.*.price' => 'nullable|integer|min:0|max:100000000',
        ]);
        $rows = collect($d['items'])->filter(fn($i) => (int)($i['qty'] ?? 0) > 0);
        if ($rows->isEmpty()) return back()->withErrors('Isi minimal 1 barang.')->withInput();
        DB::transaction(function () use ($rows, $d, $r) {
            $p = Purchase::create(['user_id'=>$r->user()->id, 'supplier'=>$d['supplier'], 'total'=>0]);
            $total = 0;
            foreach ($rows as $pid => $i) {
                $prod = Product::lockForUpdate()->findOrFail($pid);
                $qty = (int)$i['qty']; $price = (int)($i['price'] ?? $prod->buy_price);
                $p->items()->create(['product_id'=>$prod->id, 'qty'=>$qty, 'price'=>$price]);
                $prod->increment('stock', $qty);
                $prod->update(['buy_price' => $price]);
                $total += $qty * $price;
            }
            $p->update(['total' => $total]);
        });
        return redirect()->route('purchases.index')->with('ok', 'Pembelian tersimpan, stok bertambah');
    }
}