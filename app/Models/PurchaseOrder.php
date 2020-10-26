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
     * Get all purchase requests.
     * 
     * @return void
     */
    public function scopePurchaseRequests($query)
    {
        return $query->where(function($query) {
            $query->whereState('In Progress')
                ->orWhere('state', 'Review')
                ->orWhere('state', 'Rejected');
        });
    }

    /**
     * Get all purchase orders.
     * 
     * @return void
     */
    public function scopePurchaseOrders($query)
    {
        return $query->where(function($query) {
            $query->whereState('Approved')
                ->orWhere('state', 'Cancelled');
        });
    }

    /**
     * Get the suppliers that owns the purchase order.
     * 
     * @return void
     */
    public function suppliers($searchQuery = null)
    {
        return $this->belongsToMany(Supplier::class)
                    ->withTimestamps()
                    ->where(function($query) use($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('email', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('address', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('contacts', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('mode_of_payment', 'LIKE', '%' . $searchQuery . '%');
                    });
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
     * Local scope for searching purchase orders.
     * 
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchPurchaseOrders($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }
    
}
