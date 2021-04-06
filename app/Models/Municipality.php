<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipality extends Model
{
    use HasFactory;

    protected $fillable = [
        'name'
    ];

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function barangays()
    {
        return $this->hasMany(Barangay::class);
    }

        /**
     * Local scope for searching items.
     *
     * @param  $query
     * @param  string $search
     * @return void
     */
    public function scopeSearchMunicipalities($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                });
    }
}
