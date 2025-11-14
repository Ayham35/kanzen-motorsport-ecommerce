<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['order_id','User_id', 'product_name', 'Quantity', 'total'];

    public function order() {
        return $this->belongsTo(Order::class);
    }

    public function products() {
        return $this->hasMany(Product::Class);
    }
}
