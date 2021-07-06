<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'tin',
        'address',
        'contact_number',
        'is_atc',
        'withholding_tax',
        'vat_type',
        'contact_person',
        'contact_person_number',
    ];

    public function scopeSearchVendors($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    public  function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function payable()
    {
        return $this->morphOne(Payable::class, 'partner');
    }

    public function accountPayables()
    {
        return $this->morphMany(AccountPayable::class, 'partner');
    }
}
