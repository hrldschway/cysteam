<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgencyProject extends Model
{
    use HasFactory;

    public function agency() 
    {
        return $this->belongsTo('App\Models\Agency');
    }
}
