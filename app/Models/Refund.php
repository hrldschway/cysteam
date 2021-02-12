<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_items_id',
        'quantity',
        'amount'
    ];

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
