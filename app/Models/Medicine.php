<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;
use App\Enums\CostingMethod;
use Illuminate\Support\Carbon;
use Akaunting\Money\Money;

class Medicine extends Model
{
    use HasFactory, HasMedia;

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
        'costing_method',
        'is_prescribed',
    ];

    protected $attributes = [
        'costing_method' => CostingMethod::FIFO
    ];

    protected $enumCasts = [
        'costing_method' => CostingMethod::class,
    ];

    protected $appends = [
        'cost_price'
    ];

    public function getCostPriceAttribute()
    {
        return $this->inventories->avg('cost_price');
    }

    /**
     * Accessor for item price attribute.
     *
     * @return void
     */
    public function getItemPriceAttribute($value)
    {
        if ((strpos(request()->route()->getName(), 'index') !== false) || (strpos(request()->route()->getName(), 'show') !== false)) {
            return Money::PHP($value ?? 0)->format();
        }

        return $value;
    }

    /**
     * Accessor for is prescribed attribute.
     *
     * @return void
     */
    public function getIsPrescribedAttribute($value)
    {
        if(!strpos(request()->route()->getName(), 'edit') !== false) {
            return $value === 1 ? true : false;
        }

        return $value;
    }

    /**
     * Get the inventories for the medicine.
     *
     * @return void
     */
    public function inventories($searchQuery = '')
    {
        if(!empty($searchQuery)) {
            return $this->hasMany(Inventory::class)
                        ->where(function ($query) use ($searchQuery) {
                            $query->wherePurchasePrice($searchQuery)
                                ->orWhere('cost_price', $searchQuery)
                                ->orWhere('quantity', $searchQuery)
                                ->orWhere('trade_type', $searchQuery)
                                ->orWhere('warehouse', $searchQuery)
                                ->orWhere('state', $searchQuery);
                        });
        }

        return $this->hasMany(Inventory::class);
    }

    /**
     * The labels that belongs to me
     *
     * @return void
     */
    public function labels($searchQuery = '')
    {
        return $this->belongsToMany(Label::class)
                    ->withTimestamps()
                    ->select('id', 'name')
                    ->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    /**
     * The manufacturers that belong to the medicine.
     *
     * @return void
     */
    public function manufacturers($searchQuery = '')
    {
        return $this->belongsToMany(Manufacturer::class)
                    ->withTimestamps()
                    ->select('id', 'name')
                    ->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    /**
     * Get the supplier items for the medicine.
     *
     * @return void
     */
    public function supplierItems($searchQuery = '')
    {
        return $this->hasMany(SupplierItem::class)
                    ->select('id', 'name')
                    ->where('name', 'LIKE', '%' . $searchQuery . '%');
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

    /**
     * The purchase order item that belongs to medicine.
     *
     * @return void
     */
    public function purchaseOrderItem()
    {
        return $this->hasOne(PurchaseOrderItem::class);
    }

    /**
     * Local scope for searching medicines.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchMedicines($query, $searchQuery = '', $label = 'All')
    {
        return $query->when(in_array($label, Label::all('id', 'name')->sortBy('id')->pluck('name', 'id')->toArray()), function ($query) use($label) {
                    $query->whereHas('labels', function($query) use($label) {
                        $query->whereName($label);
                    });
                })->where(function($query) use($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('generic_name', 'LIKE', '%' . $searchQuery . '%');
                });
    }

    public function medias()
    {
        return $this->morphToMany(Media::class, 'mediable');
    }

    public function stockAdjustments()
    {
        return $this->hasMany(StockAdjustment::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
