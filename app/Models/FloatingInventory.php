<?php

namespace App\Models;

use AttributeAccessor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FloatingInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'cart_item_id',
        'item_id',
        'quantity'
    ];

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function cartItem()
    {
        return $this->belongsTo(CartItem::class);
    }

    public function inventory()
    {
        return $this->hasOne(Inventory::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
