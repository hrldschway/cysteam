<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class InventoryWithdrawal extends Model
{
    use HasFactory, SoftDeletes, Loggable;

    protected $fillable = [
        'employee_id',
        'supplier_id',
        'customer_id',
        'description',
        'date'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function inventoryWithdrawalItems()
    {
        return $this->hasMany(InventoryWithdrawalItem::class);
    }

    public function inventories()
    {
        return $this->morphMany(Inventory::class, 'source');
    }

    public function inventoryWithdrawalGroups()
    {
        return $this->belongsToMany(InventoryWithdrawalGroup::class)->withTimestamps();
    }

}
