<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EndingInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'requested_at',
        'description'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function itemEndingInventories()
    {
        return $this->hasMany(ItemEndingInventory::class);
    }
}
