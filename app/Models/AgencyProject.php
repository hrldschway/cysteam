<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgencyProject extends Model
{
    use HasFactory;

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
     * @return void
     */
    public function purchaseOrders()
    {
        return $this->belongsToMany(PurchaseOrder::class)->withTimestamps();
    }
}
