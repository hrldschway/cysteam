<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ExpiredInventory extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'item_id',
        'user_id',
        'warehouse_id',
        'purchase_order_item_id',
        'purchase_price',
        'quantity',
        // 'trade_type',
        'purchase_date',
        'state',
        'lot_number',
        'expiration_date'
    ];

    protected $dates = [
        'expiration_date',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function purchaseOrderItem()
    {
        return $this->belongsTo(PurchaseOrderItem::class);
    }

    public function scopeExpiredInventoriesGroupByItem($query, $searchQuery)
    {
        return $query->select('item_id')->selectRaw('sum(quantity) as quantity')
            ->where(function ($query) use ($searchQuery) {
                $query->whereHas('item', function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                    });
            })->groupBy('item_id');
    }

    public function scopeRelatedExpiredInventoriesOfItem($query, $searchQuery)
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->wherePurchasePrice($searchQuery)
                ->orWhere('quantity', $searchQuery)
                ->orWhereHas('warehouse', function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                })->orWhereHas('item', function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                });
        });
    }
}
