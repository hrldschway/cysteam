<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lot extends Model
{
    use HasFactory;

    protected $fillable = ['lot_number', 'expiration_date'];

    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }
}
