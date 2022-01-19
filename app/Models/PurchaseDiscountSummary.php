<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class PurchaseDiscountSummary extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'purchase_order_id',
        'supplier_item_discount_id',
        'supplier_discount_id',
        'is_item_discount',
        'total_discount'
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseRequest::class);
    }

    public function supplierItemDiscount()
    {
        return $this->belongsTo(SupplierItemDiscount::class);
    }

    public function supplierDiscount()
    {
        return $this->belongsTo(SupplierDiscount::class);
    }
}
