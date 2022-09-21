<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerDiscount extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'discounts',
        'is_percentage',
        'notes'
    ];

    public function scopeSearchCustomerDiscounts($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('discount', 'LIKE', '%' . $search . '%');
                });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

}
