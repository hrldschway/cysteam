<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;
use Akaunting\Money\Money;

class AgencyProject extends Model
{
    use HasFactory, HasMedia;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'agency_id',
        'name',
        'contact_person',
        'contact_number',
        'estimated_budget',
        'mode_of_payment',
        'project_activity',
        'state',
        'due_date'
    ];

    /**
     * Accessor for estimated_budget attribute.
     *
     * @return void
     */
    public function getEstimatedBudgetAttribute($value)
    {
        if((strpos(request()->route()->getName(), 'index') !== false) || (strpos(request()->route()->getName(), 'show') !== false)) {
            return Money::PHP($value ?? 0)->format();
        }

        return $value;
    }

    /**
     * Accessor for due_date attribute
     *
     * @return void
     */
    public function getDueDateAttribute($value)
    {
        if(!strpos(request()->route()->getName(), 'edit') !== false) {
            return date('F j, Y', strtotime($value));
        }

        return $value;
    }

    /**
     * Get the agency that owns the agency project.
     *
     * @return void
     */
    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    /**
     * The purchase orders that belong to agency project.
     *
     * @param string $searchQuery
     * @return void
     */
    public function purchaseOrders($searchQuery = '')
    {
        return $this->belongsToMany(PurchaseOrder::class)
                    ->withTimestamps()
                    ->where(function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('description', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('state', $searchQuery);
                        }
                    );;
    }

    /**
     * Local scope for searching projects.
     *
     * @param $query
     * @param string $searchQuery
     * @return void
     */
    public function scopeSearchProjects($query, $searchQuery = '')
    {
        return  $query->where(function($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('contact_person', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('contact_number', $searchQuery)
                        ->orWhere('estimated_budget', $searchQuery)
                        ->orWhere('mode_of_payment', $searchQuery)
                        ->orWhere('state', $searchQuery)
                        ->orWhereHas('agency', function ($query) use ($searchQuery) {
                            $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                        });
                    }
                );
    }

    public function medias()
    {
        return $this->morphToMany(Media::class, 'mediable');
    }
}
