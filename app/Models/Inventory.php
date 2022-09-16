<?php

namespace App\Models;

use App\Helpers\AttributeAccessorHelper as AttributeAccessor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Inventory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'item_id',
        'user_id',
        'warehouse_id',
        'purchase_order_item_id',
        'purchase_price',
        'original_quantity',
        'quantity',
        'purchase_date',
        'received_at',
        'state',
        'source_type',
        'source_id',
        'expiration_at',
        'lot_number',
    ];

    protected $dates = [
        'purchase_date',
        'expiration_at',
        'created_at',
        'updated_at'
    ];

    protected $appends = [
        'brand',
        'amount',
        'total_value'
    ];

    public function getBrandAttribute()
    {
        return object_get($this->item, 'brand', null);
    }

    public function getAmountAttribute()
    {
        return $this->quantity * $this->purchase_price;
    }

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getTotalValueAttribute()
    {
        return $this->quantity * $this->purchase_price;
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function itemHistory()
    {
        return $this->hasOne(ItemHistory::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shelves($searchQuery = '')
    {
        return $this->belongsToMany(Shelve::class)->withTimestamps()->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    public function lots()
    {
        return $this->belongsToMany(Lot::class)->withTimestamps();
    }

    public function waybills()
    {
        return $this->belongsToMany(Waybill::class)->withTimestamps();
    }

    public function scopeInventoriesGroupByItem($query, $searchQuery)
    {
        return $query->select('item_id')->selectRaw('sum(quantity) as quantity, sum(purchase_price * quantity) as total')
            ->where(function ($query) use ($searchQuery) {
                $query->whereQuantity($searchQuery)
                    ->orWhereHas('item', function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('item_code', 'LIKE', '%' . $searchQuery . '%');
                    });
            })->groupBy('item_id');
    }

    public function scopeRelatedInventoriesOfItem($query, $searchQuery, $sortBy = 'none')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->wherePurchasePrice($searchQuery)
                ->orWhere('quantity', $searchQuery)
                ->orWhereHas('warehouse', function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                })->orWhereHas('item', function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                });
        })->when($sortBy == 'desc' || $sortBy == 'asc', function ($query) use ($sortBy) {
            $query->orderBy('quantity', $sortBy);
        })->when($sortBy == 'none', function ($query) {
            $query->orderBy('purchase_date', 'desc');
        });
    }

    public function scopeSearchItems($query, $search = '')
    {
        return $query->whereHas('item', function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%')
                ->orWhere('generic_name', 'LIKE', '%' . $search . '%')
                ->orWhere('item_code', 'LIKE', '%' . $search . '%')
                ->orWhereHas('brand', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                });
        });
    }

    public function scopeInventoryWithItemName($query)
    {
        return $query->select('inventories.*')
            ->join('items', 'inventories.item_id', 'items.id')
            ->select('inventories.id', 'items.name');
    }

    public function cartItems()
    {
        return $this->belongsToMany(CartItem::class)->withPivot('cart_item_id')->withTimestamps();
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function purchaseOrderItem()
    {
        return $this->belongsTo(PurchaseOrderItem::class);
    }

    public function truckingItems()
    {
        return $this->belongsToMany(TruckingItem::class)->withPivot('trucking_item_id')->withTimestamps();
    }

    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }

    public function history()
    {
        return $this->morphOne(History::class, 'source');
    }

    public function histories()
    {
        return $this->morphMany(History::class, 'source');
    }

    public function inventoryExpense()
    {
        return $this->hasOne(InventoryExpense::class);
    }

    public function floatingInventory()
    {
        return $this->belongsTo(FloatingInventory::class);
    }

    public function source()
    {
        return $this->morphTo();
    }

    public function splitInventories()
    {
        return $this->hasMany(Inventory::class, 'source_id');
    }

    public function cartItemInventories()
    {
        return $this->hasMany(CartItemInventory::class);
    }
}
