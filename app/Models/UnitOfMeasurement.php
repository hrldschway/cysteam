<?php

namespace App\Models;

use AttributeAccessor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitOfMeasurement extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'abbreviation',
        'quantity'
    ];

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
