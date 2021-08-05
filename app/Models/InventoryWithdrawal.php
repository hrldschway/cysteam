<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryWithdrawal extends Model
{
    use HasFactory;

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
}
