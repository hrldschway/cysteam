<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salesperson extends Model
{
    public $table = 'salespersons';

    use HasFactory;

    protected $fillable = [
        'user_id',
        'description',
        'use_salesperson_discount',
        'is_salesperson_customers',
        'is_salesperson_items',
        'is_for_booking'
    ];

    public function scopeSearchSalespersons($query, $search = '')
    {
        return $query->whereHas('user', function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }

    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'customer_salesperson')
            ->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function truckings()
    {
        return $this->hasMany(Trucking::class);
    }

    public function salespersonItems()
    {
        return $this->hasMany(SalespersonItem::class);
    }

    public function salespersonTargetSales()
    {
        return $this->hasMany(SalespersonTargetSale::class);
    }
}
