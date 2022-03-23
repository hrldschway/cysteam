<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentAmountDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'wallet_transaction_id',
        'source_id',
        'source_type',
        'input_amount',
        'wallet_amount',
    ];

    public function source()
    {
        return $this->morphTo('source');
    }

    public function walletTransaction()
    {
        return $this->belongsTo(WalletTransaction::class);
    }
}
