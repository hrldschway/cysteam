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

    public function scopeSearchSubInventories($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                })->orWhereHas('customer', function ($query) use ($search) {
                        $query->where('personnel_name', 'LIKE', '%' . $search . '%');
                });
    }
}
