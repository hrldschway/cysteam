<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'state'
    ];

    /**
     * Get the supplier that owns the purchase order.
     * 
     * @return void
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the purchase order items for the purchase order.
     *
     * @return void
     */
    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    /**
     * The agency projects that belong to the purchase order.
     * 
     * @return void
     */
    public function agencyProjects()
    {
        return $this->belongsToMany(AgencyProject::class);
    }

    /**
     * Get the customers that belong to the purchase order.
     * 
     * @return void
     */
    public function customers()
    {
        return $this->belongsToMany(Customer::class)->withTimestamps();
    }
}
