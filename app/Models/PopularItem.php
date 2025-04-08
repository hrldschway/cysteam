<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PopularItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'last_day_sold_quantity'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
