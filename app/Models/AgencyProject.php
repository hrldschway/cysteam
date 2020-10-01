<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgencyProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'name',
        'contact_person',
        'contact_number',
        'estimated_budget',
        'mode_of_payment',
        'state',
        'due_date'
    ];

    public function agency() 
    {
        return $this->belongsTo(Agency::class);
    }
}
