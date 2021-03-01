<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trucking extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'details',
        'start_at',
        'end_at'
    ];

    public function scopeSearchTruckings($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'agents');
    }

    public function truckingItems()
    {
        return $this->hasMany(TruckingItem::class);
    }
}
