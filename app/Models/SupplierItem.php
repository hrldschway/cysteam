<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierItem extends Model
{
    use HasFactory;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'price',
        'remarks',
        'discount_rate',
        'discount',
        'is_discount_rate',
        'item_id'
    ];

    protected $attributes = [
        'discount_rate' => 0
    ];
    
    /**
     * Accessor for price attribute.
     *
     * @return void
     */
    public function getPriceAttribute($value)
    {
        if((!strpos(request()->route()->getName(), 'edit') !== false) && (request()->isMethod('GET'))) {
            return 'PHP ' . number_format($value, 2);
        }

        return $value;
    }

    /**
     * Get the supplier that owns the supplier product.
     *
     * @return void
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the item that owns the supplier item.
     *
     * @return void
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

        /**
     * Get the item that owns the supplier item.
     *
     * @return void
     */
    public function supplierItemDiscounts()
    {
        return $this->hasMany(SupplierItemDiscount::class);
    }

    public function supplierItemHistories()
    {
        return $this->hasMany(SupplierItemHistory::class);
    }
}
