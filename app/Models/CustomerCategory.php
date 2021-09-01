<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category'
    ];

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function scopeSearchCustomerCategories($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('category', 'LIKE', '%' . $search . '%');
                });
    }
}
