<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payable extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_type',
        'partner_id',
        'balance',
        'last_payment',
        'last_payment_at',
    ];

    public function partner()
    {
        return $this->morphTo();
    }

    public function payableTransactions()
    {
        return $this->hasMany(PayableTransaction::class);
    }
}
