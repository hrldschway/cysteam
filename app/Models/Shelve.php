<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shelve extends Model
{
    use HasFactory;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name'
    ];

    /**
     * The inventories that belong to the shelve.
     *
     * @return void
     */
    public function inventories()
    {
        return $this->belongsToMany(Inventory::class)->withTimestamps();
    }
}
