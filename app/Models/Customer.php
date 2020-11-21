<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;
use Akaunting\Money\Money;

class Customer extends Model
{
    use HasFactory, HasMedia;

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
     * Accessor for credit limit attribute.
     *
     * @return void
     */
    public function getCreditLimitAttribute($value)
    {
        if ($this->mode_of_payment == 'Credit') {
            if((strpos(request()->route()->getName(), 'index') !== false) || (strpos(request()->route()->getName(), 'show') !== false)) {
                return Money::PHP($value ?? 0)->format();
            }

            return $value;
        } else {
            return false;
        }
    }

    /**
     * The purchase orders that belong to customer
     *
     * @param  string $searchQuery
     * @return void
     */
    public function purchaseOrders($searchQuery = '')
    {
        return $this->belongsToMany(PurchaseOrder::class)
            ->withTimestamps()
            ->where(function ($query) use ($searchQuery) {
                $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('description', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('state', 'LIKE', '%' . $searchQuery . '%');
            });
    }

    /**
     * Local scope for searching customers.
     *
     * @param $query
     * @param string $searchQuery
     * @return void
     */
    public function scopeSearchCustomers($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('personnel_name', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('company', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('details', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('address', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('contact_number', $searchQuery)
                ->orWhere('email', $searchQuery);
        });
    }

    public function medias()
    {
        return $this->morphToMany(Media::class, 'mediable');
    }

     /**
     * Get the carts of the customer.
     *
     * @return void
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }
}
