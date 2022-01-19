<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class CartItemModifierItem extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'cart_item_id',
        'modifier_item_id',
        'cost'
    ];
    
    public function cartItem()
    {
        return $this->belongsTo(CartItem::class);
    }

    public function modifierItem()
    {
        return $this->belongsTo(ModifierItem::class);
    }
}
