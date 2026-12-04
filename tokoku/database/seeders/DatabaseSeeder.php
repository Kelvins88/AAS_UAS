<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Akun demo tiap role (role & is_active di-set manual, bukan mass assignment)
        foreach ([['Admin', 'admin@tokoku.test', 'admin'], ['Pegawai', 'pegawai@tokoku.test', 'pegawai'], ['Customer', 'customer@tokoku.test', 'customer']] as [$n, $e, $r]) {
            $u = new User(['name' => $n, 'email' => $e, 'password' => 'Passw0rd!23']);
            $u->role = $r;
            $u->is_active = true;
            $u->save();
        }

        $this->call([
            CatalogSeeder::class,      // kategori + barang
            DemoDataSeeder::class,     // customer (Faker), pembelian, penjualan, PO, pembayaran
        ]);
    }
}
