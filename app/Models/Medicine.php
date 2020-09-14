<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'generic_name',
        'effects',
        'is_prescribed',
    ];

    /**
     * The manufacturers that belong to the medicine.
     *
     * @return void
     */
    public function manufacturers()
    {
        return $this->belongsToMany(Manufacturer::class)->withTimestamps();
    }
}
