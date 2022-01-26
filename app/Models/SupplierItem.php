<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class SupplierItem extends Model
{
    use HasFactory, Loggable;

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
        'item_id',
        'supplier_id'
    ];

    protected $attributes = [
        'discount_rate' => 0
    ];

    protected $appends = [
        'discounted_price',
    ];

    public function getDiscountedPriceAttribute()
    {
        $discountedPrice = $this->price;
        foreach($this->supplierItemDiscounts as $supplierItemDiscount) {
            if($supplierItemDiscount->is_percentage) {
                $discountedPrice *= ((100 - $supplierItemDiscount->discount) / 100);
            } else {
                $discountedPrice -= $supplierItemDiscount->discount;
            }
        }
        return $discountedPrice;
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function supplierItemDiscounts()
    {
        return $this->hasMany(SupplierItemDiscount::class);
    }

    public function supplierItemHistories()
    {
        return $this->hasMany(SupplierItemHistory::class);
    }
}
