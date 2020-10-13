<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'generic_name',
        'effects',
        'item_price',
        'is_prescribed',
    ];

    /**
     * Get the inventories for the medicine.
     *
     * @return void
     */
    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    /**
     * The labels that belongs to me
     *
     * @return void
     */
    public function labels()
    {
        return $this->belongsToMany(Label::class)->withTimestamps();
    }

    /**
     * The manufacturers that belong to the medicine.
     *
     * @return void
     */
    public function manufacturers()
    {
        return $this->belongsToMany(Manufacturer::class)->withTimestamps();
    }

    /**
     * Get the supplier items for the medicine.
     *
     * @return void
     */
    public function supplierItems()
    {
        return $this->hasMany(SupplierItem::class);
    }

    /**
     * The suppliers that belongs to medicine.
     * 
     * @return void
     */
    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class)->withTimestamps();
    }

    public function purchaseOrderItem()
    {
        return $this->hasOne(PurchaseOrderItem::class);
    }

}
