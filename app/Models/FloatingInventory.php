<?php

namespace App\Models;

use AttributeAccessor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class FloatingInventory extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'cart_id',
        'cart_item_id',
        'item_id',
        'quantity',
        'is_item_ingredient',
        'is_modifier_item'
    ];

    protected $appends = [
        'item_ingredient_cost',
        'modifier_item_cost'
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

    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function getItemIngredientCostAttribute()
    {
        $cartItem = $this->cartItem;
        $item = $this->item;

        $cartItemItemIngredient = CartItemItemIngredient::where('cart_item_id', $cartItem->id)
            ->whereHas('itemIngredient', function ($query) use ($item) {
                $query->where('ingredient_id', $item->id);
            })->first();

        return $cartItemItemIngredient->cost ?? 0;
    }

    public function getModifierItemCostAttribute()
    {
        $cartItem = $this->cartItem;
        $item = $this->item;

        $cartItemModifierItem = CartItemModifierItem::where('cart_item_id', $cartItem->id)
            ->whereHas('modifierItem', function ($query) use ($item) {
                $query->where('item_id', $item->id);
            })->first();

        return $cartItemModifierItem->cost ?? 0;
    }
}
