<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Payment extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'customer_id',
        'user_id',
        'collection_transaction_id',
        'amount',
        'amount_to_words',
        'business_style',
        'payment_for',
        'is_full',
        'payment_type',
        'bank',
        'check_number',
        'date',
        'change',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function collect()
    {
        return $this->morphTo('collect');
    }

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    public function user()
    {
      return $this->belongsTo(User::class);
    }
}
