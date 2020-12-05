<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipality extends Model
{
    use HasFactory;

    /**
     * Set the fillable columns.
     * 
     * @var array
     */
    protected $fillable = [
        'name',
        'address'
    ];

    /**
     * The agencies that belongs to municipality.
     * 
     * @param string $searchQuery
     * @return void
     */
    public function agencies($searchQuery = '') 
    {
        return $this->hasMany(Agency::class)
                    ->where(function($query) use($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('address', 'LIKE', '%' . $searchQuery . '%');
                    });
    }

    /**
     * Local scope for searching municipalities.
     * 
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchMunicipalities($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }
}
