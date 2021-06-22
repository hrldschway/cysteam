<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItemSize extends Model
{
    use HasFactory;

    protected $table = "cart_item_size";

    protected $fillable = [
        'total'
    ];
}
