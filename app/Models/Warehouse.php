<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable =['name'];

    /**
     * Get the inventories that belongs to warehouse
     * 
     * @return void
     */
    public function inventories()
    {
        return $this->hasMany(Inventory::class);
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

    // public function scopeWarehousesGroupByInventories($query, $searchQuery)
    // {
    //     return $query->select('inventory_id')->selectRaw('sum(quantity) as quantity')
    //         ->where(function ($query) use ($searchQuery) {
    //             $query->whereQuantity($searchQuery)
    //                 ->orWhereHas('inventory', function ($query) use ($searchQuery) {
    //                     $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    //                 });
    //         })->groupBy('inventory_id');
    // }

    // public function scopeRelatedWarehousesOfInventory($query, $searchQuery, $sortBy = 'none')
    // {
    //     return $query->where(function ($query) use ($searchQuery) {
    //         $query->wherePurchasePrice($searchQuery)
    //             ->orWhere('quantity', $searchQuery)
    //             ->orWhereHas('warehouse', function ($query) use ($searchQuery) {
    //                 $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    //             })->orWhereHas('item', function ($query) use ($searchQuery) {
    //                 $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    //             });
    //     })->when($sortBy == 'desc' || $sortBy == 'asc', function($query) use($sortBy) {
    //         $query->orderBy('inventories.quantity', $sortBy);
    //     })->when($sortBy == 'none', function($query) {
    //         $query->orderBy('purchase_date', 'desc');
    //     });
    // }

    // public function scopeInventoryWithItemName($query)
    // {
    //     return $query->select('inventories.*')
    //         ->join('items', 'inventories.item_id', 'items.id')
    //         ->select('inventories.id', 'items.name');
    // }
}
