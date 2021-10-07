<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'variant_id',
        'item_id',
        'quantity',
        'price',
        'cost'
    ];

    public function item() {
        return $this->belongsTo(Item::class);
    }

    public function variant() {
        return $this->belongsTo(Variant::class);
    }

    public function itemIngredients() {
        return $this->hasMany(ItemIngredient::class);
    }
}
