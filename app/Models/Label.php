<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Label extends Model
{
    use HasFactory;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = ['name'];

    /**
     * The medicines that belongs to label.
     *
     * @param  string $searchQuery
     * @return void
     */
    public function medicines($searchQuery = '')
    {
        return $this->belongsToMany(Medicine::class)
                    ->withTimestamps()
                    ->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    /**
     * Local scope for searching labels.
     * 
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchLabels($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }
}
