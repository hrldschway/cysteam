<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryWithdrawal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_id',
        'description'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function inventoryWithdrawalItems()
    {
        return $this->hasMany(InventoryWithdrawalItem::class);
    }

    public function inventories()
    {
        return $this->morphMany(Inventory::class, 'source');
    }
}
