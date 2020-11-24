<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'purchase_price',
        'cost_price',
        'quantity',
        'trade_type',
        'warehouse',
        'purchase_date',
        'state',
        'medicine_id',
        'user_id'
    ];

    /**
     * Accessor for purchase_price attribute.
     *
     * @return void
     */
    // public function getPurchasePriceAttribute($value)
    // {
    //     if (!strpos(request()->route()->getName(), 'edit') !== false) {
    //         return 'PHP ' . number_format($value, 2);
    //     }

    //     return $value;
    // }

    /**
     * Accessor for cost_price attribute.
     *
     * @return void
     */
    // public function getCostPriceAttribute($value)
    // {
    //     if (!strpos(request()->route()->getName(), 'edit') !== false) {
    //         return 'PHP ' . number_format($value, 2);
    //     }

    //     return $value;
    // }

    /**
     * Accessor for purchase date attribute.
     *
     * @return void
     */
    public function getPurchaseDateAttribute($value)
    {
        if (!strpos(request()->route()->getName(), 'edit') !== false) {
            return date('F j, Y', strtotime($value));
        }

        return $value;
    }

    /**
     * Get the medicine that owns the inventory.
     *
     * @return void
     */
    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    /**
     * Get the user that owns the inventory.
     *
     * @return void
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The shelves that belong to the inventory.
     *
     * @return void
     */
    public function shelves($searchQuery = '')
    {
        return $this->belongsToMany(Shelve::class)->withTimestamps()->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    /**
     * The lots that belongs to inventory.
     *
     * @return void
     */
    public function lots()
    {
        return $this->belongsToMany(Lot::class)->withTimestamps();
    }

    /**
     * The waybills that belong to the inventory.
     *
     * @return void
     */
    public function waybills()
    {
        return $this->belongsToMany(Waybill::class)->withTimestamps();
    }

    /**
     * Local scope of inventories grouped by medicine.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeInventoriesGroupByMedicine($query, $searchQuery)
    {
        return $query->select('medicine_id')->selectRaw('sum(quantity) as quantity')
            ->where(function ($query) use ($searchQuery) {
                $query->whereQuantity($searchQuery)
                    ->orWhereHas('medicine', function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                    });
            })->groupBy('medicine_id');
    }

    /**
     * Local scope of related inventories of medicine.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeRelatedInventoriesOfMedicine($query, $searchQuery)
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->wherePurchasePrice($searchQuery)
                ->orWhere('cost_price', $searchQuery)
                ->orWhere('quantity', $searchQuery)
                ->orWhere('warehouse', $searchQuery)
                ->orWhereHas('medicine', function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                });
        });
    }

    /**
     * Local scope for fetching inventories with medicine name.
     *
     * @param  $query
     * @return void
     */
    public function scopeInventoryWithMedicineName($query)
    {
        return $query->select('inventories.*')
            ->join('medicines', 'inventories.medicine_id', 'medicines.id')
            ->select('inventories.id', 'medicines.name');
    }

    public function medias()
    {
        return $this->medicine->medias();
    }

    public function cartItems()
    {
        return $this->belongsToMany(CartItem::class)->withTimestamps();
    }
}
