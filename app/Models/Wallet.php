<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    public function partner()
    {
        return $this->morphTo('partner');
    }

    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function salesDiscount()
    {
        return $this->morphOne(SalesDiscount::class, 'source');
    }
}
