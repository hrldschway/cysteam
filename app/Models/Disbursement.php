<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disbursement extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_type',
        'partner_id',
        'user_id',
        'payable_transaction_id',
        'particulars',
        'amount',
        'transaction'
    ];

    public function partner()
    {
        return $this->morphTo();
    }
}
