<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class CartItemItemIngredient extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'cart_item_id',
        'item_ingredient_id',
        'cost'
    ];

    public function cartItem()
    {
        return $this->belongsTo(CartItem::class);
    }

    public function itemIngredient()
    {
        return $this->belongsTo(ItemIngredient::class);
    }
}
