<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * Local scope for searching labels.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchBrands($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    public function medicines()
    {
        return $this->hasMany(Medicine::class);
    }
}
