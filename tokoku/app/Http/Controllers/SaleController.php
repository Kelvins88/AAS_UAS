<?php
namespace App\Http\Controllers;
use App\Models\{Product,Sale,User};
use App\Services\SaleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Log};
use Illuminate\Validation\Rule;

class SaleController extends Controller {
    public function index() { return view('sales.index', ['items' => Sale::with('customer')->latest()->paginate(15)]); }
    public function create() {
        return view('sales.create', [
            'products' => Product::with('category')->where('stock','>',0)->orderBy('name')->get(),
            'customers' => User::where('role','customer')->orderBy('name')->get(),
        ]);
    }
    public function store(Request $r) {
        $d = $r->validate([
            'customer_id' => ['nullable', Rule::exists('users','id')->where('role','customer')],
            'method' => ['required', Rule::in(['tunai','transfer','qris'])],
            'items' => 'required|array', 'items.*' => 'nullable|integer|min:0|max:1000',
        ]);
        $sale = SaleService::create($d['items'], $d['customer_id'] ?? null, $r->user()->id, 'langsung');
        $sale->payments()->create(['method'=>$d['method'], 'amount'=>$sale->total, 'status'=>'diterima']);
        $sale->update(['payment_status' => 'lunas']);
        return redirect()->route('sales.show', $sale)->with('ok', 'Penjualan tersimpan');
    }
    public function show(Sale $sale) { return view('sales.show', ['sale' => $sale->load('items.product','payments','customer')]); }
    public function status(Request $r, Sale $sale) {
        $d = $r->validate(['status' => ['required', Rule::in(['diproses','selesai','batal'])]]);
        if ($sale->status === 'batal') return back()->withErrors('Transaksi sudah dibatalkan.');
        DB::transaction(function () use ($sale, $d) {
            if ($d['status'] === 'batal')
                foreach ($sale->items as $i) Product::whereKey($i->product_id)->increment('stock', $i->qty);
            $sale->update(['status' => $d['status']]);
        });
        Log::info('STATUS_SALE', ['by'=>$r->user()->id, 'sale'=>$sale->id, 'status'=>$d['status']]);
        return back()->with('ok', 'Status diperbarui');
    }
}