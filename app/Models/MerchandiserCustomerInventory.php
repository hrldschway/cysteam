<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MerchandiserCustomerInventory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'merchandiser_customer_item_id',
        'cart_id',
        'stocks',
        'inventory_at',
        'state',
        'remarks',
        'is_new_stocks'
    ];

    public function merchandiserCustomerItem()
    {
        return $this->belongsTo(MerchandiserCustomerItem::class);
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }
}
