<?php

namespace App\Models;

use App\Helpers\AttributeAccessorHelper as AttributeAccessor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Size extends Model
{
    use HasFactory, SoftDeletes, Loggable;

    protected $fillable = [
        'name',
        'unit_of_measurement',
        'quantity',
        'width',
        'height',
        'length',
        'weight',
    ];

    protected $appends = [
        'total_quantity',
    ];

    public function scopeSearchSizes($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%')
                ->orWhere('unit_of_measurement', 'LIKE', '%' . $search . '%');
        });
    }

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucwords($value);
    }

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getTotalQuantityAttribute() {
        return AttributeAccessor::format_quantity($this->quantity
            * object_get($this->pivot, 'total', object_get($this, 'pivot_total', 1)));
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

    public function bookingItems()
    {
        return $this->belongsToMany(BookingItem::class)->withPivot('total')->withTimestamps();
    }

    public function inventoryCountDiscrepancies()
    {
        return $this->belongsToMany(InventoryCountDiscrepancy::class)->withPivot('total')->withTimestamps();
    }

    public function adjustmentRequestItems()
    {
        return $this->belongsToMany(AdjustmentRequestItem::class)
            ->withPivot('total', 'acquired_quantity')->withTimestamps();
    }

    public function badOrderItems()
    {
        return $this->belongsToMany(BadOrderItem::class)->withPivot('total')->withTimestamps();
    }

    public function returnItems()
    {
        return $this->belongsToMany(ReturnItem::class)->withPivot('total')->withTimestamps();
    }

    public function inventoryWithdrawalItems()
    {
        return $this->belongsToMany(InventoryWithdrawalItem::class)->withPivot('total')->withTimestamps();
    }
}
