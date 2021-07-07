<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiptItem extends Model
{
    use HasFactory;

    protected $fillable = [
        "receipt_id",
        "item_id",
        "booking_item_id",
        "size_quantity",
        "quantity",
        "unit_of_measurement",
        "cost",
        "price",
        "gross_profit",
        "cost_of_sales",
        "item_discount",
        "is_item_discount_percentage",
        "discount",
        "total_amount",
        "state",
    ];

    protected $appends = [
        'price_with_tax',
        'total_quantity',
        'unit_price_with_discount',
    ];

    public function getPriceWithTaxAttribute()
    {
        return applyTax($this->price);
    }

    public function getTotalQuantityAttribute()
    {
        return $this->size_quantity * $this->quantity;
    }

    public function getUnitPriceWithDiscountAttribute()
    {
        if($this->is_item_discount_percentage) {
            return $this->price_with_tax * ((100 - $this->discount) / 100);
        } else {
            return $this->price_with_tax - $this->discount;
        }
    }

    public function cartItem()
    {
        return $this->belongsTo(CartItem::class);
    }
}
