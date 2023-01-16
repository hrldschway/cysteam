<?php

namespace App\Models;

use AttributeAccessor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class InventoryWithdrawalItem extends Model
{
    use HasFactory, Loggable;
    
    protected $fillable = [
        'inventory_withdrawal_id',
        'item_id',
        'quantity',
        'amount'
    ];

    protected $appends = [
        'quantity_by_piece',
    ];
  
    public function getQuantityByPieceAttribute()
    {
        return AttributeAccessor::getPieceQuantity($this->sizes, $this);
    }

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function inventoryWithdrawal()
    {
        return $this->belongsTo(InventoryWithdrawal::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class)->withPivot('total')->withTimestamps();
    }
}
