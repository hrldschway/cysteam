<?php

namespace App\Models;

use App\Enums\UnitOfMeasurement;
use App\Models\Presenters\BookingItemPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use AttributeAccessor;

class BookingItem extends Model
{
    use BookingItemPresenter;
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'item_id',
        'price',
        'discount_value',
        'is_percentage',
        'discount_amount',
        'price_markup_percentage',
        'is_markup_percentage',
        'price_markup_amount',
        'quantity'
    ];

    protected $appends = [
        'discount',
        'discount_rate',
        'discount_rate_amount',
        'gross_amount',
        'price_with_tax',
        'price_with_discount',
        'tax_price_with_markup',
        'total_discount',
        'total_price',
        'total_size_quantity',
        'quantity_by_piece',
        'served_quantity_sizes',
        'served_quantity_piece',
        'served_quantity_total_price',
        'receipt_item_sizes',
    ];

    protected $attributes = [
        'served_quantity' => 0,
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class)->withPivot('total')->withTimestamps();
    }

    public function cartItem()
    {
        return $this->hasOne(CartItem::class);
    }

    public function truckingItems()
    {
        return $this->belongsToMany(TruckingItem::class)
            ->withPivot('quantity')->withTimestamps();
    }

    public function receiptItems()
    {
        return $this->hasMany(ReceiptItem::class)
            ->whereHas('receipt', function ($query) {
                $query->where('is_first_receipt', true);
            });
    }
}
