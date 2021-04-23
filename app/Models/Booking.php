<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id'];

    protected $appends = [
        'vatable_sales',
        'total_payment',
        'vat_amount',
    ];

    public function getTotalPaymentAttribute()
    {
        return round($this->bookingItems->sum('total_price'), 2);
    }

    public function getVatAmountAttribute()
    {
        return round($this->total_payment * 0.12, 2);
    }

    public function getVatableSalesAttribute()
    {
        return $this->total_payment - $this->vat_amount;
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
