<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manufacturer extends Model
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
     * The medicines that belong to the manufacturer.
     *
     * @return void
     */
    public function medicines()
    {
        return $this->belongsToMany(Medicine::class)->withTimestamps();
    }
}
