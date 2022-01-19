<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class SupplierItemDiscount extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'supplier_item_id',
        'item_id',
        'discount',
        'is_percentage',
        'description'
    ];

    public function supplierItem()
    {
        return $this->belongsTo(SupplierItem::class);
    }

    public function Items()
    {
        return $this->hasMany(Item::class);
    }

    public function purchaseDiscountSummary()
    {
        return $this->hasOne(PurchaseDiscountSummary::class);
    }

    public function suppliers()
    {
        return $this->belongsTo(Supplier::class);
    }
}
