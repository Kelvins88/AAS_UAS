<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->foreignId('category_id')->constrained(); $t->string('name');
            $t->unsignedInteger('price'); $t->unsignedInteger('buy_price')->default(0);
            $t->unsignedInteger('stock')->default(0); $t->string('image')->nullable(); $t->timestamps();
        });
        Schema::create('purchases', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained(); $t->string('supplier');
            $t->unsignedBigInteger('total'); $t->timestamps();
        });
        Schema::create('purchase_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('purchase_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained(); $t->unsignedInteger('qty'); $t->unsignedInteger('price');
        });
        Schema::create('sales', function (Blueprint $t) {
            $t->id(); $t->string('code')->unique();
            $t->foreignId('customer_id')->nullable()->constrained('users');
            $t->foreignId('user_id')->nullable()->constrained('users');
            $t->string('type');            
            $t->string('status');          
            $t->string('payment_status');  
            $t->unsignedBigInteger('total'); $t->timestamps();
        });
        Schema::create('sale_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained(); $t->unsignedInteger('qty'); $t->unsignedInteger('price');
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id(); $t->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $t->string('method'); $t->unsignedBigInteger('amount');
            $t->string('proof')->nullable(); $t->string('status'); // menunggu | diterima | ditolak
            $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['payments','sale_items','sales','purchase_items','purchases','products','categories'] as $t) Schema::dropIfExists($t);
    }
};
