<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class BadOrder extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'cart_item_id',
        'quantity',
        'amount',
        'is_returned',
        'customer_id',
        'reference_number',
    ];

    protected $appends = [
        'sales_discount_amount',
        'item_discount_amount',
        'total_amount',
    ];

    public function getItemDiscountAmountAttribute()
    {
        return round($this->badOrderItems->sum('total_discount'), 2);
    }

    
    public function getServedQuantityTotalPaymentAttribute()
    {
        return $this->badOrderItems->sum('served_quantity_total_price');
    }

    public function getSalesDiscountAttribute()
    {
        if($this->customer->pricing && $this->customer->pricing->is_percentage) {
            $salesDiscount = object_get($this->customer->pricing, 'sales_discount', 0);
        } else {
            $salesDiscount = object_get($this->customer->pricing, 'fixed_discount', 0);
        }
        return $salesDiscount;
    }

    public function getSalesDiscountAmountAttribute()
    {
        $salesDiscountAmount = 0;

        if(!$this->customer){
            return $salesDiscountAmount;
        }

        if($this->customer->pricing && $this->customer->pricing->is_percentage) {
            $salesDiscountAmount = round($this->served_quantity_total_payment * ($this->sales_discount / 100), 2);
        } else {
            $salesDiscountAmount = object_get($this->customer->pricing, 'fixed_discount', 0);
        }
        return $salesDiscountAmount;
    }
    
    public function getTotalAmountAttribute()
    {
        return round(($this->badOrderItems->sum('total_price') - $this->sales_discount_amount), 2);
    }

    public function cartItem()
    {
        return $this->belongsTo(CartItem::class);
    }

    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }

    public function scopeFilterByDate($query, $filter = null)
    {
        switch($filter) {
            case "today":
                $query->whereDate('created_at', Carbon::now());
                break;
            case "range":
                $query->whereDate('created_at', '>=' , request()->start)
                      ->whereDate('created_at', '<=' , request()->end);
                break;
            default:
                $query->whereDate('created_at', Carbon::now());
                break;
        }
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function badOrderItems()
    {
        return $this->hasMany(BadOrderItem::class);
    }
}
