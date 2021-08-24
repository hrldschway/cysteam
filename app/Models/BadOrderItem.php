<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BadOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
      'bad_order_id',
      'item_id',
      'quantity',
      'amount',
    ];

    public function badOrder()
    {
        return $this->belongsTo(BadOrder::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class)->withPivot('total')->withTimestamps();
    }
}
