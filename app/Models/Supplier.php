<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;

class Supplier extends Model
{
    use HasFactory, HasMedia;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'address',
        'contacts',
        'mode_of_payment'
    ];

    /**
     * Get the supplier items for the supplier.
     *
     * @return void
     */
    public function supplierItems($searchQuery = '')
    {
        return $this->hasMany(SupplierItem::class)
                    ->where(function($query) use ($searchQuery) {
                        $query->where('price', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('remarks', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhereHas('medicine', function($query) use($searchQuery) {
                                $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                            });
                    });
    }

    /**
     * The purchase orders that belong to customer
     * 
     * @param  string $searchQuery
     * @return void
     */
    public function purchaseOrders($searchQuery = '')
    {
        return $this->belongsToMany(PurchaseOrder::class)
                    ->withTimestamps()
                    ->where(function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('description', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('state', 'LIKE', '%' . $searchQuery . '%');
                    });
    }

    /**
     * Get the purchase order items for the supplier.
     *
     * @return void
     */
    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    /**
     * The medicines that belongs to supplier.
     * 
     * @return void
     */
    public function medicines()
    {
        return $this->belongsToMany(Medicine::class)->withTimestamps();
    }

    /**
     * Local scope for searching suppliers.
     * 
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchSuppliers($query, $searchQuery = '')
    {
        return  $query->where(function($query) use($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('email', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('address', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('contacts', 'LIKE', '%' . $searchQuery . '%');
                });
    }
    
    public function medias()
    {
        return $this->morphToMany(Media::class, 'mediable');
    }
}
