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

    public function scopeSearchSupplierItems($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->whereHas('supplier', function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            });
        });
    }

    public function getDiscountedPriceAttribute()
    {
        $supplier = Supplier::find($this->supplier_id);
        $discountedPrice = $this->price;

        if ($this->supplierItemDiscounts->isNotEmpty()) {
            foreach($this->supplierItemDiscounts as $supplierItemDiscount) {
                if($supplierItemDiscount->is_percentage) {
                    $discountedPrice *= ((100 - $supplierItemDiscount->discount) / 100);
                    if ($supplier->supplierDiscounts) {
                        $supplierDiscounts = $supplier->supplierDiscounts()->orderBy('created_at')->get();
                        if ($supplier->is_trailing_discount) {
                            foreach ($supplierDiscounts as $supplierDiscount) {
                                if ($supplierDiscount->is_percentage) {
                                    $percentDecimal = $supplierDiscount->discount / 100;
                                    $discountedPrice *= (1- $percentDecimal);
                                }
                            }
                        } else {
                            $sumOfDiscounts = $supplierDiscounts->sum('discount');
                            $notTrailingDiscount = $sumOfDiscounts / 100;
                            $discountValue = $discountedPrice * $notTrailingDiscount;
                            $discountedPrice -= $discountValue;
                        }
                    }
                } else {
                    $discountedPrice -= $supplierItemDiscount->discount;
                }
            }
        } else {
            // if ($supplier->supplierDiscounts) {
            //     $supplierDiscounts = $supplier->supplierDiscounts()->orderBy('created_at')->get();
            //     if ($supplier->is_trailing_discount) {
            //         foreach ($supplierDiscounts as $supplierDiscount) {
            //             if ($supplierDiscount->is_percentage) {
            //                 $percentDecimal = $supplierDiscount->discount / 100;
            //                 $discountedPrice *= (1- $percentDecimal);
            //             }
            //         }
            //     } else {
            //         $sumOfDiscounts = $supplierDiscounts->sum('discount');
            //         $notTrailingDiscount = $sumOfDiscounts / 100;
            //         $discountValue = $discountedPrice * $notTrailingDiscount;
            //         $discountedPrice -= $discountValue;
            //     }
            // }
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
