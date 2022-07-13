<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemInventoryMovement extends Model
{
    use HasFactory;

    protected $table = 'advance_item_inventory_movements';

    protected $fillable = [
        'item_id',
        'cart_id',
        'date_filter'
    ];

    public function scopeSearchItemInventoryMovements($query, $searchQuery = '')
    {
        return $query->whereHas('item', function ($query) use ($searchQuery) {
            $query->where('name', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function card()
    {
        return $this->belongsTo(Cart::class);
    }
}
