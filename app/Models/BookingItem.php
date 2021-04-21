<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use AttributeAccessor;

class BookingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'item_id',
        'price',
        'quantity'
    ];

    protected $appends = [
        'total_price',
        'total_size_quantity',
        'quantity_by_piece',
    ];

    public function getTotalPriceAttribute()
    {
        return $this->quantity * $this->price;
    }
    
    public function getTotalSizeQuantityAttribute()
    {
        return AttributeAccessor::getTotalSizeQuantity($this->sizes);
    }

    public function getQuantityByPieceAttribute()
    {
        return AttributeAccessor::getPieceQuantity($this->sizes, $this);
    }

    public function getQuantityAttribute($value)
    {
        $whole = (int) $value;
        if ($value) {
            $fraction = $value - $whole;
            if($fraction == '.0') {
                return $whole;
            }
        } else {
            $value = 0;
        }
        
        return $value;
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class)->withPivot('total')->withTimestamps();
    }
}
