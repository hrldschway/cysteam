<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalespersonCustomerCategory extends Model
{
    use HasFactory;

    protected $fillables = [
        'name'
    ];

    public function scopeSearchSalespersonCustomerCategories($query, $search = '')
    {
        return $query->where('name', 'LIKE', '%' . $search . '%');
    }

    public function salespersonItems()
    {
        return $this->hasMany(SalespersonItem::class);
    }
}
