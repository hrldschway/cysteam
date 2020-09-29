<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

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
    public function supplierItems()
    {
        return $this->hasMany(SupplierItem::class);
    }

    /**
     * Get the purchase orders for the supplier.
     *
     * @return void
     */
    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
}
