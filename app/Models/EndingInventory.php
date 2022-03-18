<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class EndingInventory extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'requested_at',
        'description',
        'user_id'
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
