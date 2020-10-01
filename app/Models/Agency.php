<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasFactory;

    protected $fillable = [
        'municipality_id',
        'name',
        'address'
    ];

    public function municipality() 
    {
        return $this->belongsTo(Municipality::class);
    }

    public function agencyProjects()
    {
        return $this->hasMany(AgencyProject::class);
    }
}
