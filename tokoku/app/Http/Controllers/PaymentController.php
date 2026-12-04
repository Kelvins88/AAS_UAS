<?php
namespace App\Http\Controllers;
use App\Models\{Payment,Sale};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Log,Storage};
use Illuminate\Validation\Rule;

class PaymentController extends Controller {
    public function pay(Request $r, Sale $sale) {   // customer upload bukti
        abort_unless($sale->customer_id === $r->user()->id && $sale->status !== 'batal' && $sale->payment_status === 'belum', 403);
        $d = $r->validate([
            'method' => ['required', Rule::in(['transfer','qris'])],
            'proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $sale->payments()->create([
            'method' => $d['method'], 'amount' => $sale->total,
            'proof' => $r->file('proof')->store('proofs'),   // disk private (bukan public)
            'status' => 'menunggu',
        ]);
        $sale->update(['payment_status' => 'menunggu']);
        return back()->with('ok', 'Bukti terkirim, menunggu verifikasi.');
    }
    public function verify(Request $r, Payment $payment) {   // staff
        $d = $r->validate(['action' => ['required', Rule::in(['terima','tolak'])]]);
        abort_if($payment->status !== 'menunggu' || $payment->sale->status === 'batal', 422);
        $ok = $d['action'] === 'terima';
        $payment->update(['status' => $ok ? 'diterima' : 'ditolak']);
        $payment->sale->update(['payment_status' => $ok ? 'lunas' : 'belum']);
        Log::info('PEMBAYARAN_'.strtoupper($d['action']), ['by'=>$r->user()->id, 'payment'=>$payment->id]);
        return back()->with('ok', 'Pembayaran diproses');
    }
    public function cash(Sale $sale) {   // staff catat tunai
        abort_if($sale->payment_status === 'lunas' || $sale->status === 'batal', 422);
        $sale->payments()->create(['method'=>'tunai', 'amount'=>$sale->total, 'status'=>'diterima']);
        $sale->update(['payment_status' => 'lunas']);
        return back()->with('ok', 'Pembayaran tunai dicatat');
    }
    public function proof(Request $r, Payment $payment) {   // file private, cek hak akses
        abort_unless($r->user()->isStaff() || $payment->sale->customer_id === $r->user()->id, 403);
        abort_unless($payment->proof && Storage::exists($payment->proof), 404);
        return Storage::response($payment->proof);
    }
}