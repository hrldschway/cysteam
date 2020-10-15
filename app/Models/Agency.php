<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasFactory;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'municipality_id',
        'name',
        'address'
    ];

    /**
     * Get the municipality that owns the agency.
     * 
     * @return void
     */
    public function municipality() 
    {
        return $this->belongsTo(Municipality::class);
    }

    /**
     * The agency projects that belongs to
     * '
     * @param  string $searchQuery
     * @return void the agency.
     */
    public function agencyProjects($searchQuery = '')
    {
        return $this->hasMany(AgencyProject::class)
                    ->where(function($query) use($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('contact_person', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('contact_number', $searchQuery)
                            ->orWhere('estimated_budget', $searchQuery)
                            ->orWhere('mode_of_payment', $searchQuery)
                            ->orWhere('state', $searchQuery);
                    });
    }

    /**
     * Local scope for searching agencies.
     * 
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchAgencies($query, $searchQuery = '')
    {
        return $query->where(function($query) use($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('address', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhereHas('municipality', function($query) use($searchQuery) {
                            $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                        });
                });
    }
}
