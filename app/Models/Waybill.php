<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Waybill extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'transaction_number',
        'voy_no',
        'carrier',
        'shipper',
        'consignee',
        'origin',
        'destination',
        'mode_of_payment',
        'shipped_date',
        'received_date'
    ];

    /**
     * Get the packages of the waybill.
     *
     * @return void
     */
    public function packages()
    {
        return $this->hasMany(Package::class);
    }

    /**
     * The inventories that belongs to the waybill.
     *
     * @return void
     */
    public function inventories()
    {
        return $this->belongsToMany(Inventory::class)->withTimestamps();
    }
}
