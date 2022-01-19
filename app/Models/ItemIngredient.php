<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ItemIngredient extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'item_variant_id',
        'ingredient_id',
        'quantity',
        'cost',
        'unit_of_measurement',
    ];

    public function itemVariant()
    {
        return $this->belongsTo(ItemVariant::class, 'item_variant_id');
    }

    public function ingredient()
    {
        return $this->belongsTo(Item::class, 'ingredient_id');
    }

    public function cartItemItemIngredients()
    {
        return $this->hasMany(CartItemItemIngredient::class);
    }
}
