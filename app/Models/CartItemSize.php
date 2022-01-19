<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class CartItemSize extends Model
{
    use HasFactory, Loggable;

    protected $table = "cart_item_size";

    protected $fillable = [
        'total'
    ];
}
