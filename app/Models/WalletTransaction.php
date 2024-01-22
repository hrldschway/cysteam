<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\SoftDeletes;

class WalletTransaction extends Model
{
    use HasFactory, Loggable;
    use SoftDeletes;

    protected $fillable = [
        'wallet_id',
        'payment_id',
        'source_id',
        'source_type',
        'amount',
        'remaining_amount',
        'type',
        'is_used',
    ];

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

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}
