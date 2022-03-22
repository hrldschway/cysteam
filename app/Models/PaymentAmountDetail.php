<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentAmountDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_id',
        'source_type',
        'input_amount',
        'wallet_amount',
    ];

    public function source()
    {
        return $this->morphTo('source');
    }
}
