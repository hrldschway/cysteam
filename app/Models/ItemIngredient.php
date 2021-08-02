<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemIngredient extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'ingredient_id',
        'quantity',
        'unit_of_measurement',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function ingredient()
    {
        return $this->belongsTo(Item::class);
    }
}
