<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalespersonTargetSale extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillables = [
        'salesperson_id',
        'month',
        'target_amount',
        'actual_amount'
    ];

    public function scopeSearchSalespersonTargetSales($query, $search = '')
    {
        return $query->whereHas('salesperson', function ($query) use ($search) {
            $query->whereHas('user', function($query) use($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            });
        });
    }

    public function salesperson()
    {
        return $this->belongsTo(Salesperson::class);
    }
}
