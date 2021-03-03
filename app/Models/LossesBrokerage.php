<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LossesBrokerage extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'date',
        'transaction_type',
        'quantity',
        'reason',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
     public function generalInventory()
     {
         return $this->morphOne(GeneralInventory::class, 'source');
     }

    public function scopeSearchLossesBrokerages($query, $searchQuery = '')
    {
        return $query->whereHas('item', function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                    });
    }
}
