<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class AdjustmentRequestItem extends Model
{
    use HasFactory, Loggable;

    protected $appends = [
        'acquired_quantity',
    ];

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

    public function getQuantityByPieceAttribute()
    {
        return $this->quantity - $this->sizes->sum('total_quantity');
    }

    public function getAcquiredQuantityAttribute()
    {
        return $this->quantity_by_piece + $this->sizes->sum('pivot.acquired_quantity');
    }

    public function adjustmentRequest()
    {
        return $this->belongsTo(AdjustmentRequest::class);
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

    public function item()
    {
        return $this->morphTo('item');
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class)
            ->withPivot('total', 'acquired_quantity')->withTimestamps();
    }

    public function getUnitPriceWithDiscountAttribute()
    {
        return object_get($this->item, 'unit_price_with_discount', 0);
    }
}
