<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('customer')->after('email');
            $t->string('photo')->nullable();
            $t->boolean('is_active')->default(true);
        });
    }
    public function down(): void {
        Schema::table('users', fn(Blueprint $t) => $t->dropColumn(['role','photo','is_active']));
    }
};
