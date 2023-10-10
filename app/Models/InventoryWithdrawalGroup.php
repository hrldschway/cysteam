<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryWithdrawalGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'total_amount',
        'total_sales'
    ];

    public function scopeSearchInventoryWithdrawalGroups($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }
    
    public function inventoryWithdrawals()
    {
        return $this->belongsToMany(InventoryWithdrawal::class)->withTimestamps();
    }
}
