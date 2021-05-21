<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'discount_rate',
        'sales_discount',
        'fixed_discount',
        'is_percentage',
    ];

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function pricingItems()
    {
        return $this->hasMany(PricingItem::class);
    }
}
