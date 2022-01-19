<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class SalesDiscount extends Model
{
    use HasFactory, Loggable;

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
