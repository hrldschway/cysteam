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
     * Accessor for credit limit attribute.
     * 
     * @return void
     */
    public function getCreditLimitAttribute($value)
    {
        if(!strpos(request()->route()->getName(), 'edit') !== false) {
            return 'PHP ' . number_format($value, 2);
        }

        return $value;
    }

    /**
     * The purchase orders that belong to customer
     * 
     * @param  string $searchQuery
     * @return void
     */
    public function purchaseOrders($searchQuery = '') {
        return $this->belongsToMany(PurchaseOrder::class)
                    ->withTimestamps()
                    ->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    /**
     * Local scope for searching customers.
     * 
     * @param $query
     * @param string $searchQuery
     * @return void
     */
    public function scopeSearchCustomers($query, $searchQuery = '') {
        return $query->where(function($query) use($searchQuery) {
                    $query->where('personnel_name', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('company', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('details', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('address', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('contact_number', $searchQuery)
                        ->orWhere('email', $searchQuery);
                });
    }

    public function getCreditLimitAttribute($val) {
        return 'PHP ' . number_format($val, 2);
    }
}
