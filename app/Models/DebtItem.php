<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DebtItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'debt_id',
        'item_id',
        'quantity',
        'price',
        'total',
    ];

    public function scopeSearchDebtItems($query, $search = '')
    {
        return $query->whereHas('item', function($query) use ($search){
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }

    public function debt()
    {
        return $this->belongsTo(Debt::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
