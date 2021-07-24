<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingItem extends Model
{
    use HasFactory;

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

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function pricing()
    {
        return $this->belongsTo(Pricing::class);
    }
}
