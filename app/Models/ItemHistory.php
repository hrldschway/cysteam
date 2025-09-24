<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_id',
        'item_id',
        'user_id',
        'type',
        'amount',
        'item_name'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function inventory()
    {
        return $this->belongsTo(inventory::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
