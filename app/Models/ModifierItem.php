<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ModifierItem extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'modifier_id',
        'item_id',
        'quantity',
        'price'
    ];

    public function modifier()
    {
        return $this->belongsTo(Modifier::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function cartItemModifierItem()
    {
        return $this->hasMany(CartItemModifierItem::class);
    }
}
