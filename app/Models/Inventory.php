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
    public function shelves()
    {
        return $this->belongsToMany(Shelve::class)->withTimestamps();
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
}
