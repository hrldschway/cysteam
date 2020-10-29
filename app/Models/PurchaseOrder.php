<?php

namespace App\Models;

use App\Enums\PurchaseOrderState;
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
     * Get all purchase orders.
     * 
     * @return void
     */
    public function scopePurchaseOrders($query, $state = 'All', $searchQuery = '')
    {
        return $query->when(in_array($state, PurchaseOrderState::getValues()), function($query) use($state) {
                    $query->whereState($state);
                })->where(function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('description', 'LIKE', '%' . $searchQuery . '%');
                })->orderBy('state');
    }

    /**
     * Get the purchase order items for the purchase order.
     *
     * @param  string $searchQuery
     * @return void
     */
    public function purchaseOrderItems($searchQuery = '')
    {
        return $this->hasMany(PurchaseOrderItem::class)
            ->where(function($query) use($searchQuery) {
                $query->where('quantity', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('price', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhereHas('medicine', function($query) use($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                    });
            });
    }

    /**
     * The agency projects that belong to the purchase order.
     * 
     * @param  string $searchQuery
     * @return void
     */
    public function agencyProjects($searchQuery = '')
    {
        return $this->belongsToMany(AgencyProject::class)
                    ->withTimestamps()
                    ->where(function($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('contact_person', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('contact_number', $searchQuery)
                            ->orWhere('estimated_budget', $searchQuery)
                            ->orWhere('mode_of_payment', $searchQuery)
                            ->orWhere('state', $searchQuery);
                        }
                    );
    }

    /**
     * The customers that belongs to purchase order.
     * 
     * @param  string $searchQuery
     * @return void
     */
    public function customers($searchQuery = '')
    {
        return $this->belongsToMany(Customer::class)
                    ->withTimestamps()
                    ->where(function($query) use($searchQuery) {
                        $query->where('personnel_name', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('company', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('details', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('address', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('contact_number', $searchQuery)
                            ->orWhere('email', $searchQuery);
                    });
    }

    /**
     * Get the purchase request that owns the purchase order.
     * 
     * @return void
     */
    public function purchaseRequest()
    {
        return $this->belongsTo(PurchaseRequest::class);
    }
    
}
