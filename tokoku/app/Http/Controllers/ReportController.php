<?php
namespace App\Http\Controllers;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller {
    private function data(Request $r): array {
        $d = $r->validate(['from' => 'required|date', 'to' => 'required|date|after_or_equal:from']);
        $sales = Sale::with('customer')->where('payment_status','lunas')->where('status','!=','batal')
            ->whereBetween('created_at', [$d['from'].' 00:00:00', $d['to'].' 23:59:59'])->orderBy('created_at')->get();
        return [$d, $sales];
    }
    public function index(Request $r) {
        if (!$r->hasAny(['from','to'])) return view('reports.index', ['sales' => null, 'd' => null]);
        [$d, $sales] = $this->data($r);
        return view('reports.index', compact('sales','d'));
    }
    public function pdf(Request $r) {
        [$d, $sales] = $this->data($r);
        return Pdf::loadView('reports.pdf', compact('sales','d'))->download("laporan-penjualan-{$d['from']}_{$d['to']}.pdf");
    }
}