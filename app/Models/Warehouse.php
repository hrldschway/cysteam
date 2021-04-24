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
