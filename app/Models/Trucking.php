<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Trucking extends Model
{
    use HasFactory, SoftDeletes, Loggable;

    protected $fillable = [
        'salesperson_id',
        'name',
        'details',
        'is_locked',
        'start_at',
        'end_at',
        'volume',
        'weight'
    ];

    protected $appends = [
        'total_trucking_items',
        'value_of_items',
        'potential_profit',
        'purchase_price'
    ];

    public function scopeSearchTruckings($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    public function getTotalTruckingItemsAttribute()
    {
        return $this->truckingItems->sum('quantity');
    }

    public function getPurchasePriceAttribute()
    {
        $purchasePrice = 0;

        foreach ($this->truckingItems as $truckingItem) {
            $item = $truckingItem->item;
            $purchasePrice += $item->inventories->avg('purchase_price') * $truckingItem->quantity;
        }

        return $purchasePrice;
    }

    public function getValueOfItemsAttribute()
    {
        $totalTruckingValue = 0;

        foreach ($this->truckingItems as $truckingItem) {
            $item = $truckingItem->item;

            $totalTruckingValue += ($truckingItem->quantity) * ($item->price_with_tax);
        }

        return $totalTruckingValue;
    }

    public function getPotentialProfitAttribute()
    {
        return $this->value_of_items - $this->purchase_price;
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function truckingItems($searchQuery = '')
    {
        return $this->hasMany(TruckingItem::class)
            ->whereHas('item', function ($query) use ($searchQuery) {
                $query->where('name', 'LIKE', '%' . $searchQuery . '%');
            });
    }

    public function batchDeliveries()
    {
        return $this->belongsToMany(BatchDelivery::class)->withTimestamps();
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class)->withPivot('job_description')->withTimestamps();
    }

    public function salesperson()
    {
        return $this->belongsTo(Salesperson::class);
    }
}
