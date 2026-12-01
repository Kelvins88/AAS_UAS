<?php
namespace App\Http\Controllers;
use App\Models\{Payment,Product,Sale};
use Illuminate\Http\Request;

class DashboardController extends Controller {
    public function __invoke(Request $r) {
        $u = $r->user();
        $stats = $u->isStaff() ? [
            'Barang' => Product::count(),
            'Penjualan hari ini' => Sale::whereDate('created_at', today())->count(),
            'PO menunggu' => Sale::where('type','po')->where('status','pending')->count(),
            'Bayar menunggu verifikasi' => Payment::where('status','menunggu')->count(),
        ] : [
            'Order saya' => Sale::where('customer_id',$u->id)->count(),
            'Belum dibayar' => Sale::where('customer_id',$u->id)->where('payment_status','belum')->count(),
        ];
        return view('dashboard', compact('stats'));
    }
}