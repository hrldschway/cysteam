<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class AppDiscount extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'name',
        'discount',
        'is_percentage',
        'type',
    ];

    public function scopeSearchAppDiscounts($query, $search = '')
    {
        $query->where(function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }
}
