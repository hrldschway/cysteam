<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount',
        'customer_id',
        'reference_number',
        'date_at',
        'is_submitted'
    ];

    protected $appends = [
        'total_amount',
    ];

    public function getTotalAmountAttribute()
    {
        return round(($this->salesReturnItems->sum('total_price') - $this->sales_discount_amount), 2);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function salesReturnItems()
    {
        return $this->hasMany(SalesReturnItem::class);
    }
}
