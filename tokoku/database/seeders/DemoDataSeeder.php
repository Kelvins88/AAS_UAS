<?php

namespace Database\Seeders;

use App\Models\{Payment, Product, Purchase, Sale, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Data transaksi contoh 30 hari terakhir agar dashboard & laporan PDF terisi.
 * Stok tidak dikurangi di sini supaya katalog tetap terlihat penuh.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        // 12 customer tambahan (password sama untuk demo)
        $customers = collect([User::where('email', 'customer@tokoku.test')->first()]);
        for ($i = 0; $i < 12; $i++) {
            $u = new User([
                'name' => $faker->name(),
                'email' => $faker->unique()->userName().'@tokoku.test',
                'password' => 'Passw0rd!23',
            ]);
            $u->role = 'customer';
            $u->is_active = $i !== 11; // satu akun nonaktif untuk uji A07
            $u->save();
            $customers->push($u);
        }

        $staff = User::whereIn('role', ['admin', 'pegawai'])->get();
        $products = Product::all();

        // Pembelian dari supplier
        foreach (range(1, 6) as $n) {
            $at = Carbon::now()->subDays($faker->numberBetween(1, 30))->setTime($faker->numberBetween(8, 16), $faker->numberBetween(0, 59));
            $p = new Purchase(['user_id' => $staff->random()->id, 'supplier' => $faker->company(), 'total' => 0]);
            $p->created_at = $at; $p->updated_at = $at; $p->save();
            $total = 0;
            foreach ($products->random($faker->numberBetween(3, 6)) as $prod) {
                $qty = $faker->numberBetween(10, 48);
                $p->items()->create(['product_id' => $prod->id, 'qty' => $qty, 'price' => $prod->buy_price]);
                $total += $qty * $prod->buy_price;
            }
            $p->total = $total; $p->save();
        }

        // Penjualan kasir (langsung, lunas) dan PO customer (berbagai status)
        foreach (range(1, 40) as $n) {
            $isPo = $faker->boolean(40);
            $at = Carbon::now()->subDays($faker->numberBetween(0, 30))->setTime($faker->numberBetween(8, 20), $faker->numberBetween(0, 59));
            $customer = $isPo ? $customers->random() : ($faker->boolean(50) ? $customers->random() : null);

            if ($isPo) {
                [$status, $pay] = $faker->randomElement([
                    ['pending', 'belum'], ['pending', 'menunggu'], ['diproses', 'lunas'], ['selesai', 'lunas'], ['selesai', 'lunas'], ['batal', 'belum'],
                ]);
            } else {
                [$status, $pay] = ['selesai', 'lunas'];
            }

            $sale = new Sale([
                'code' => 'INV-'.$at->format('ymdHis').str_pad((string) $n, 3, '0', STR_PAD_LEFT),
                'customer_id' => $customer?->id,
                'user_id' => $isPo ? null : $staff->random()->id,
                'type' => $isPo ? 'po' : 'langsung',
                'status' => $status, 'payment_status' => $pay, 'total' => 0,
            ]);
            $sale->created_at = $at; $sale->updated_at = $at; $sale->save();

            $total = 0;
            foreach ($products->random($faker->numberBetween(1, 4)) as $prod) {
                $qty = $faker->numberBetween(1, 5);
                $sale->items()->create(['product_id' => $prod->id, 'qty' => $qty, 'price' => $prod->price]);
                $total += $qty * $prod->price;
            }
            $sale->total = $total; $sale->save();

            if ($pay !== 'belum') {
                $pm = new Payment([
                    'method' => $isPo ? $faker->randomElement(['transfer', 'qris']) : $faker->randomElement(['tunai', 'tunai', 'transfer', 'qris']),
                    'amount' => $total,
                    'status' => $pay === 'lunas' ? 'diterima' : 'menunggu',
                ]);
                $pm->sale_id = $sale->id;
                $pm->created_at = $at; $pm->updated_at = $at;
                $pm->save();
            }
        }
    }
}
