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
     * @return void
     */
    public function agencyProjects()
    {
        return $this->belongsToMany(AgencyProject::class);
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
