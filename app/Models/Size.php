<?php

namespace App\Models;

use AttributeAccessor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Size extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'unit_of_measurement',
        'quantity'
    ];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucwords($value);
    }

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function items()
    {
        return $this->belongsToMany(Item::class)->withTimestamps();
    }

    public function cartItems()
    {
        return $this->belongsToMany(CartItem::class)->withPivot('total')->withTimestamps();
    }
    
    public function purchaseRequestItems()
    {
        return $this->belongsToMany(PurchaseRequestItem::class)->withPivot('total')->withTimestamps();
    }
    
    public function receiptEntries()
    {
        return $this->belongsToMany(ReceiptEntry::class)->withPivot('total')->withTimestamps();
    }
    
    public function truckingItems()
    {
        return $this->belongsToMany(TruckingItem::class)->withPivot('total')->withTimestamps();
    }
}
