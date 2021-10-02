<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\AttributeAccessorHelper as AttributeAccessor;
use Carbon\Carbon;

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
        "receipt_date",
        "created_at",
        "updated_at",
    ];

    protected $appends = [
        'price_with_tax',
        'total_quantity',
        'unit_price_with_discount',
        'item_with_brand',
        'lot_number',
    ];

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getItemWithBrandAttribute()
    {
        return $this->item->name_with_brand;
    }

    public function getPriceWithTaxAttribute()
    {
        return round(applyTax($this->price), 2);
    }

    public function getTotalQuantityAttribute()
    {
        return $this->size_quantity * $this->quantity;
    }

    public function getUnitPriceWithDiscountAttribute()
    {
        if($this->is_item_discount_percentage) {
            return $this->price_with_tax * ((100 - $this->item_discount) / 100);
        } else {
            return $this->price_with_tax - $this->item_discount;
        }
    }

    public function getDiscountDisplayAttribute()
    {
        $discount = AttributeAccessor::format_quantity($this->item_discount);

        if($this->is_item_discount_percentage) {
            $discount = AttributeAccessor::format_quantity($this->item_discount) . '%';
        }

        return $discount;
    }

    public function cartItem()
    {
        return $this->belongsTo(CartItem::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function receipt()
    {
        return $this->belongsTo(Receipt::class);
    }

    public function bookingItem()
    {
        return $this->belongsTo(BookingItem::class);
    }

    public function scopeFilterByDate($query, $filter = null)
    {
        switch($filter) {
            case "today":
                $query->whereDate('receipt_date', Carbon::now());
                break;
            case "range":
                $query->whereDate('receipt_date', '>=' , request()->start)
                      ->whereDate('receipt_date', '<=' , request()->end);
                break;
            default:
                $query->whereDate('receipt_date', Carbon::now());
                break;
        }
    }
}
