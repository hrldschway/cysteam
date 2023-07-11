<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Pricing extends Model
{
    use HasFactory, SoftDeletes, Loggable;

    protected $fillable = [
        'name',
        'description',
        'discount_rate',
        'sales_discount',
        'fixed_discount',
        'is_percentage',
    ];

    public function scopeSearchPricings($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function pricingItems()
    {
        return $this->hasMany(PricingItem::class);
    }
}
