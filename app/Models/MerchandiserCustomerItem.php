<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MerchandiserCustomerItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'merchandiser_customer_id',
        'item_id',
        'customer_price',
        'stocks',
        'inventory_level',
        'received_stocks_at'
    ];

    public function scopeSearchMerchandiserItems($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->whereHas('item', function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            });
        });
    }

    public function merchandiserCustomer()
    {
        return $this->belongsTo(MerchandiserCustomer::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function merchandiserCustomerInventories()
    {
        return $this->hasMany(MerchandiserCustomerInventory::class);
    }

    public function merchandiserPurchaseOrderItem()
    {
        return $this->hasOne(MerchandiserPurchaseOrderItem::class);
    }
}
