<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use AttributeAccessor;
use Illuminate\Support\Facades\DB;

class TruckingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'trucking_id',
        'item_id',
        'quantity',
        'price'
    ];

    protected $appends = [
        'price_with_tax',
        'piece_quantity',
        'cart_sold_quantity',
        'remaining',
        'oversold',
        'difference'
    ];

    public function scopeSearchTruckingItems($query, $search = '')
    {
        return $query->whereHas('item', function($query) use($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }

    public function getDifferenceAttribute() 
    {
        $diferrence = ($this->cart_sold_quantity * $this->item->price_with_tax) - ($this->actual_quantity * $this->item->price_with_tax );

        return $diferrence;
    }

    public function getPriceWithTaxAttribute()
    {
        return round(applyTax($this->price), 2);
    }

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getPriceAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getActualQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getCartSoldQuantityAttribute()
    {
			$soldQuantity = CartItem::select(DB::raw('SUM(cart_items.quantity) as quantity'))
				->join('carts', 'cart_items.cart_id', '=', 'carts.id')
				->where('carts.trucking_id', $this->trucking_id)
				->where('cart_items.item_id', $this->item_id)
				->get();
			
        // $soldQuantity = 0;

        // if ($this->trucking->carts->count() > 0) {
        //     $carts = $this->trucking->carts;

        //     foreach ($carts as $cart) {
        //       $receipt = $cart->receipts()->whereHas('receiptItems', function ($query) {
        //         $query->where('item_id', $this->item_id);
        //       })->latest()->first();

        //       if ($receipt) {
        //         $receiptItem = $receipt->receiptItems()->where('item_id', $this->item_id)->first();

        //         $soldQuantity += $receiptItem->total_quantity;
        //       }
        //     }
        // }

        return $soldQuantity ? $soldQuantity[0]->quantity : 0;
    }

    public function getRemainingAttribute()
    {
        $remaining = $this->quantity - $this->cart_sold_quantity;

        return ($remaining > 0) ? $remaining : 0;
    }

    public function getOversoldAttribute()
    {
        $oversold = $this->cart_sold_quantity - $this->quantity;

        return ($oversold > 0) ? $oversold : 0;
    }

    public function getEndingInventoryAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getPieceQuantityAttribute()
    {
        return AttributeAccessor::getPieceQuantity($this->sizes, $this);
    }

    public function trucking()
    {
        return $this->belongsTo(Trucking::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function inventories()
    {
        return $this->belongsToMany(Inventory::class)->withPivot('inventory_id', 'quantity')->withTimestamps();
    }

    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class)
            ->withPivot('total')->withTimestamps();
    }

    public function bookingItems()
    {
        return $this->belongsToMany(BookingItem::class)
            ->withPivot('quantity')->withTimestamps();
    }
}
