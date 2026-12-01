<?php
namespace App\Http\Controllers;
use App\Models\{Product,Sale};
use App\Services\SaleService;
use Illuminate\Http\Request;

class OrderController extends Controller {
    public function index(Request $r) { return view('orders.index', ['items' => Sale::where('customer_id',$r->user()->id)->latest()->paginate(15)]); }
    public function create() { return view('orders.create', ['products' => Product::with('category')->where('stock','>',0)->orderBy('name')->get()]); }
    public function store(Request $r) {
        $d = $r->validate(['items' => 'required|array', 'items.*' => 'nullable|integer|min:0|max:1000']);
        $sale = SaleService::create($d['items'], $r->user()->id, null, 'po');
        return redirect()->route('orders.show', $sale)->with('ok', 'PO dibuat. Silakan lakukan pembayaran.');
    }
    public function show(Request $r, Sale $sale) {
        abort_unless($sale->customer_id === $r->user()->id, 403);   // cegah IDOR
        return view('orders.show', ['sale' => $sale->load('items.product','payments')]);
    }
}