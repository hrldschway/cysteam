<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class PricingItem extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'item_id',
        'pricing_id',
        'discount',
        'is_percentage'
    ];

    protected $attributes = [
        'discount' => 0,
        'is_percentage' => true,
    ];

    public function scopeSearchPricingItems($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->whereHas('item', function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            });
        });
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function pricing()
    {
        return $this->belongsTo(Pricing::class);
    }
}
