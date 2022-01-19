<?php

namespace App\Models;

use App\Enums\AdjustmentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Warehouse extends Model
{
    use HasFactory, SoftDeletes, Loggable;

    protected $fillable =['name'];

    protected $append = ['bad_stock_quantity'];

    public function getBadStockQuantityAttribute()
    {
        $inventories = $this->inventories;
        $quantity = 0;

        foreach ($inventories as $inventory) {
            $badStocks = $inventory->item->inventoryAdjustments()->where('adjustment_type', AdjustmentType::BADSTOCK)->sum('quantity');
            $quantity += $badStocks;
        }

        return $quantity;
    }

    /**
     * Get the inventories that belongs to warehouse
     *
     * @return void
     */
    public function inventories($searchQuery = '')
    {
        return $this->hasMany(Inventory::class)
                ->whereHas('item', function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                });
    }

    public function expiredInventories()
    {
        return $this->hasMany(ExpiredInventory::class);
    }

    /**
     * Local scope for searching warehouses.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchWarehouses($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    public function scopeSearchWarehouseInventories($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    public function receiptEntryInventories()
    {
        return $this->hasMany(ReceiptEntryInventory::class);
    }
}
