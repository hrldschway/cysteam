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
        'transaction',
        'reference',
        'mode_of_payment',
        'bank_name',
        'check_number',
    ];

    public function partner()
    {
        return $this->morphTo();
    }

    public function payableTransaction()
    {
        return $this->belongsTo(PayableTransaction::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pettyCashes()
    {
        return $this->belongsToMany(PettyCash::class)->withTimestamps();
    }
}
