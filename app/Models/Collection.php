<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    use HasFactory;

    /**
     * Attributes to be set by default when creating an instance of the model.
     *
     * @var array $attributes
     */
    protected $fillable = [
        'receipt_id',
        'amount',
        'amount_to_words',
        'date',
        'business_style',
        'payment_for',
        'is_payment',
        'bank',
        'check_number'
    ];

    /**
     * Get the customer that owns the collection.
     *
     * @return void
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * The carts that belongs to the customer.
     *
     * @return void
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }
}
