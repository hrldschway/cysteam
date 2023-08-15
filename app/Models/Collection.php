<?php

namespace App\Models;

use App\Models\Presenters\CollectionPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Collection extends Model
{
    use CollectionPresenter;
    use HasFactory, Loggable;

    protected $fillable = [
        'customer_id',
        'balance',
        'last_payment',
        'last_payment_at'
    ];

    protected $dates = [
        'last_payment_at'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function collectionTransactions()
    {
        return $this->hasMany(CollectionTransaction::class);
    }
}
