<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Liquidation extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'petty_cash_id',
        'series_id',
        'amount',
        'is_liquidated',
    ];

    public function pettyCash()
    {
        return $this->belongsTo(PettyCash::class);
    }

    public function pettyCashDisbursements()
    {
        return $this->hasMany(PettyCashDisbursement::class);
    }

    public function payableTransaction()
    {
        return $this->morphOne(PayableTransaction::class, 'source');
    }
}
