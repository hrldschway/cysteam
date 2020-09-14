<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasFactory;

    public function municipality() 
    {
        return $this->belongsTo('App\Models\Municipality');
    }

    public function agencyProjects()
    {
        return $this->hasMany('App\Models\AgencyProject');
    }
}
