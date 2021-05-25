<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdjustmentRequestItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'adjustment_request_id',
        'item_id',
        'item_type',
        'price',
        'quantity',
        'amount',
        'description',
        'adjustment_state',
        'is_returned'
    ];

    public function adjustmentRequest()
    {
        return $this->belongsTo(AdjustmentRequest::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function scopeSearchAdjustmentRequestItems($query, $searchQuery = '')
    {
        return $query->where('quantity', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('price', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('amount', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhereHas('item', function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                    });
    }

    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }
}
