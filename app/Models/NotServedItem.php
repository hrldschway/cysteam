<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotServedItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'not_served_at',
        'user_id',
		'document_id'
    ];

    public function scopeSearchNotServedItems($query, $search = '') 
    {
        return $query->whereHas('item', function($query) use($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
