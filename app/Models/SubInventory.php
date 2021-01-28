<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubInventory extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function customer()
    {
        return $this->hasOne(Customer::class);
    }
}
