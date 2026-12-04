<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        // nama => harga jual (Rp); harga beli & stok dibuat acak oleh Faker
        $catalog = [
            'Sembako' => [
                'Beras Premium 5 kg' => 72000, 'Minyak Goreng 2 L' => 38000, 'Gula Pasir 1 kg' => 17500,
                'Telur Ayam 1 kg' => 29000, 'Tepung Terigu 1 kg' => 13000, 'Garam Dapur 500 g' => 5000,
                'Kecap Manis 520 ml' => 24000, 'Mi Instan Goreng (dus)' => 115000,
            ],
            'Minuman' => [
                'Air Mineral 600 ml' => 4000, 'Air Mineral Galon 19 L' => 21000, 'Kopi Bubuk 200 g' => 24500,
                'Teh Celup isi 25' => 9000, 'Susu UHT 1 L' => 19500, 'Minuman Isotonik 500 ml' => 7500,
                'Sirup Rasa Jeruk 460 ml' => 21000, 'Teh Botol 450 ml' => 6000,
            ],
            'Makanan Ringan' => [
                'Keripik Kentang 68 g' => 11000, 'Biskuit Kelapa 300 g' => 15000, 'Wafer Cokelat 140 g' => 9500,
                'Kacang Atom 250 g' => 14000, 'Cokelat Batang 62 g' => 12500, 'Roti Tawar Kupas' => 17000,
            ],
            'Perlengkapan Mandi' => [
                'Sabun Mandi Batang' => 4500, 'Sampo Sachet (isi 12)' => 12000, 'Pasta Gigi 190 g' => 16000,
                'Sikat Gigi Soft' => 8500, 'Sabun Cair Isi Ulang 450 ml' => 23000, 'Deodoran Roll On' => 21500,
            ],
            'Kebersihan Rumah' => [
                'Deterjen Bubuk 1,8 kg' => 39000, 'Sabun Cuci Piring 780 ml' => 15500, 'Pembersih Lantai 800 ml' => 17500,
                'Pewangi Pakaian 900 ml' => 22000, 'Tisu Gulung isi 10' => 33000, 'Kantong Sampah Besar' => 12000,
            ],
            'Alat Tulis' => [
                'Buku Tulis 38 Lembar (pak 10)' => 32000, 'Pulpen Hitam (pak 12)' => 27000, 'Pensil 2B (pak 12)' => 30000,
                'Penghapus Putih' => 3000, 'Spidol Papan Tulis' => 9000, 'Lakban Bening 2 inci' => 11000,
            ],
        ];

        foreach ($catalog as $catName => $items) {
            $cat = Category::firstOrCreate(['name' => $catName]);
            foreach ($items as $name => $price) {
                Product::updateOrCreate(['name' => $name], [
                    'category_id' => $cat->id,
                    'price'       => $price,
                    'buy_price'   => (int) (round($price * $faker->randomFloat(2, 0.70, 0.85) / 100) * 100),
                    'stock'       => $faker->numberBetween(8, 150),
                ]);
            }
        }
    }
}
