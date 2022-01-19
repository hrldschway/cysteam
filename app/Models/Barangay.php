<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Barangay extends Model
{
    use HasFactory, SoftDeletes, Loggable;

    protected $fillable = [
        'name',
        'municipality_id'
    ];

    public function scopeSearchBarangays($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                });
    }

    public function municipality()
    {
        return $this->belongsTo(Municipality::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }
}
