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
        'type',
        'description'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
