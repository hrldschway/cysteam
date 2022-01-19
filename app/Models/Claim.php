<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Claim extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'partner_type',
        'partner_id',
        'claim_type_id',
        'amount',
        'is_submitted'
    ];

    public function scopeSearchClaims($query, $search = '')
    {
        return $query->whereHas('partner', function($query) use($search) {
            $query->when(in_array('name', $query->getModel()->getFillable()), function($query) use($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            })->when(in_array('company', $query->getModel()->getFillable()), function($query) use($search) {
                $query->where('personnel_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('extension_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('company', 'LIKE', '%' . $search . '%');
            });
        });
    }

    public function partner()
    {
        return $this->morphTo();
    }

    public function claimType()
    {
        return $this->belongsTo(ClaimType::class);
    }
}
