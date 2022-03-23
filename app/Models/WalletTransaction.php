<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class WalletTransaction extends Model
{
    use HasFactory, Loggable;

    public function source()
    {
        return $this->morphTo('source');
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
    
    public function paymentAmountDetails()
    {
        return $this->hasMany(PaymentAmountDetail::class);
    }
}
