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
        "state",
    ];

    protected $appends = [
        'total_quantity',
    ];

    public function getTotalQuantityAttribute()
    {
        return $this->size_quantity * $this->quantity;
    }

    public function cartItem()
    {
        return $this->belongsTo(CartItem::class);
    }
}
