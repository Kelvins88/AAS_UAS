<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach ([['Admin','admin@tokoku.test','admin'],['Pegawai','pegawai@tokoku.test','pegawai'],['Customer','customer@tokoku.test','customer']] as [$n,$e,$r]) {
            $u = new \App\Models\User(['name'=>$n,'email'=>$e,'password'=>'Passw0rd!23']);
            $u->role = $r; $u->save();
        }
        $c = \App\Models\Category::create(['name'=>'Umum']);
        \App\Models\Product::create(['category_id'=>$c->id,'name'=>'Contoh Barang','price'=>10000,'buy_price'=>7000,'stock'=>50]);
    }
}
