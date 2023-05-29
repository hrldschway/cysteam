<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalespersonItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillables = [
        'salesperson_id',
        'item_id',
        'salesperson_customer_category_id',
        'price'
    ];

    public function scopeSearchSalespersonItems($query, $search = '')
    {
        return $query->whereHas('item', function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }

    public function salesperson()
    {
        return $this->belongsTo(Salesperson::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function salespersonCustomerCategory()
    {
        return $this->belongsTo(SalespersonCustomerCategory::class);
    }
}
