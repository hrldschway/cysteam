<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class CartItemInventory extends Model
{
    use HasFactory, Loggable;

    protected $table = "cart_item_inventory";

    protected $fillable = [
        'cart_item_id',
        'quantity',
        'inventory_id',
        'item_id',
    ];

    public function cartItem()
    {
        return $this->belongsTo(CartItem::class);
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
