<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiptEntry extends Model
{
    use HasFactory;

    public function getReceivedQuantityAttribute($value)
    {
        if(preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $value)) {
            $whole = (int) $value;
            $fraction = $value - $whole;
            if($fraction == '.0') {
                return $whole;
            }
        }
        
        return $value;
    }

    public function getBalanceAttribute($value)
    {
        if(preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $value)) {
            $whole = (int) $value;
            $fraction = $value - $whole;
            if($fraction == '.0') {
                return $whole;
            }
        }
        
        return $value;
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function purchaseOrderItem()
    {
        return $this->belongsTo(PurchaseOrderItem::class);
    }
    
    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }

    public function receiptEntryInventories()
    {
        return $this->hasMany(ReceiptEntryInventory::class);
    }
}
