<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Presenters\ReceiptItemPresenter;
use App\Scopes\CartItemReportScope;
use App\Scopes\ReceiptItemScope;
use Carbon\Carbon;

class ReceiptItem extends Model
{
    use HasFactory;
    use ReceiptItemPresenter;

    protected $fillable = [
        "receipt_id",
        "item_id",
        "item_variant_id",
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
        'expiration',
    ];

    protected $appends = [
        'price_with_tax',
        'total_quantity',
        'unit_price_with_discount',
        'item_with_brand',
        'lot_number',
    ];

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
