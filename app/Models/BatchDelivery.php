<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class BatchDelivery extends Model
{
    use HasFactory, Loggable;

    protected $fillable = ['name'];

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }

    public function truckings()
    {
        return $this->belongsToMany(Trucking::class)->withTimestamps();
    }
}
