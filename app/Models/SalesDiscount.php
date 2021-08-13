<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesDiscount extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'amount',
        'source_type',
        'source_id',
    ];

    public function source()
    {
        return $this->morphTo();
    }
}
