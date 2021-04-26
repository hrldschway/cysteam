<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id'];

    protected $appends = [
        'item_discount_amount',
        'gross_amount',
        'sales_discount',
        'sales_discount_amount',
        'sales_discount_price',
        'served_quantity_total_payment',
        'total_payment',
        'vatable_sales',
        'vat_amount',
    ];

    public function getItemDiscountAmountAttribute()
    {
        return round($this->bookingItems->sum('total_discount'), 2);
    }

    public function getGrossAmountAttribute()
    {
        return round($this->bookingItems->sum('gross_amount'), 2);
    }

    public function getTotalPaymentAttribute()
    {
        return round($this->bookingItems->sum('total_price'), 2);
    }

    public function getServedQuantityTotalPaymentAttribute()
    {
        return $this->bookingItems->sum('served_quantity_total_price');
    }

    public function getVatAmountAttribute()
    {
        return $this->served_quantity_total_payment * 0.12;
    }

    public function getVatableSalesAttribute()
    {
        return $this->served_quantity_total_payment - $this->vat_amount;
    }

    public function getSalesDiscountAttribute()
    {
        $salesDiscount = 0;
        $this->customer->pricing && $salesDiscount =  object_get($this->customer->pricing, 'sales_discount', 0);
        return $salesDiscount;
    }

    public function getSalesDiscountAmountAttribute()
    {
        return round($this->served_quantity_total_payment
            * ($this->sales_discount / 100), 2);
    }

    public function getSalesDiscountPriceAttribute()
    {
        return $this->served_quantity_total_payment
            - $this->sales_discount_amount;
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function bookingItems()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }
}
