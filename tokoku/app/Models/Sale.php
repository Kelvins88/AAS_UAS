<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['code','customer_id','user_id','type','status','payment_status','total'];
    public function items() { return $this->hasMany(SaleItem::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
}
