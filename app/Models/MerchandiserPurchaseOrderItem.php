<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MerchandiserPurchaseOrderItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'merchandiser_purchase_order_id',
        'merchandiser_customer_item_id',
        'suggested_quantity',
        'approved_quantity'
    ];

    public function scopeSearchMerchandiserPurchaseOrderItems($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->whereHas('merchandiserCustomerItem', function ($query) use ($search) {
                $query->whereHas('item', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                });
            });
        });
    }

    public function merchandiserPurchaseOrder()
    {
        return $this->belongsTo(MerchandiserPurchaseOrder::class);
    }

    public function merchandiserCustomerItem()
    {
        return $this->belongsTo(MerchandiserCustomerItem::class);
    }
}
