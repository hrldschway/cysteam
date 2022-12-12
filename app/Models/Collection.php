<?php

namespace App\Models;

use App\Scopes\CartReportScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Collection extends Model
{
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

    protected static function booted()
    {
        static::addGlobalScope(new CartReportScope);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function collectionTransactions()
    {
        return $this->hasMany(CollectionTransaction::class);
    }
}
