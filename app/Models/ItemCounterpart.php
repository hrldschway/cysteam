<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemCounterpart extends Model
{
    use HasFactory;

    protected $table = 'item_counterparts';

    protected $fillable = [
        'item_id',
        'counterpart_id'
    ];

    public function scopeSearchItemCounterparts($query, $searchQuery = '')
    {
        return $query->whereHas('counterpart', function ($query) use ($searchQuery) {
            $query->where('name', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function counterpart()
    {
        return $this->belongsTo(Item::class);
    }
}
