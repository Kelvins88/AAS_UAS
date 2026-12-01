<?php
namespace App\Services;
use App\Models\{Product, Sale};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService {
    public static function create(array $items, ?int $customerId, ?int $cashierId, string $type): Sale {
        $items = array_filter($items, fn($q) => (int)$q > 0);
        if (!$items) throw ValidationException::withMessages(['items' => 'Pilih minimal 1 barang.']);
        return DB::transaction(function () use ($items, $customerId, $cashierId, $type) {
            $sale = Sale::create([
                'code' => 'INV-'.now()->format('ymdHis').random_int(100, 999),
                'customer_id' => $customerId, 'user_id' => $cashierId, 'type' => $type,
                'status' => $type === 'po' ? 'pending' : 'selesai', 'payment_status' => 'belum', 'total' => 0,
            ]);
            $total = 0;
            foreach ($items as $pid => $qty) {
                $p = Product::lockForUpdate()->findOrFail($pid);   // harga & stok dari DB, bukan dari client
                $qty = (int)$qty;
                if ($p->stock < $qty) throw ValidationException::withMessages(['items' => "Stok {$p->name} tidak cukup."]);
                $p->decrement('stock', $qty);
                $sale->items()->create(['product_id'=>$p->id, 'qty'=>$qty, 'price'=>$p->price]);
                $total += $p->price * $qty;
            }
            $sale->update(['total' => $total]);
            return $sale;
        });
    }
}