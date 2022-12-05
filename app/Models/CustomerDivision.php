<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerDivision extends Model
{
    use HasFactory;

    protected $fillable = [
        'name'
    ];

    public function scopeSearchCustomerDivisions($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }
}
