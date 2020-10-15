<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'personnel_name',
        'company',
        'details',
        'address',
        'contact_number',
        'email',
        'mode_of_payment',
        'credit_limit'
    ];

    /**
     * Get the purchase orders that belongs to the customer.
     * 
     * @return void
     */
    public function purchaseOrders()
    {
        return $this->belongsToMany(PurchaseOrder::class)->withTimestamps();
    }
}
