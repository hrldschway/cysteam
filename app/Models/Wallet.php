<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Wallet extends Model
{
    use HasFactory, Loggable;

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

    public function scopeSearchWallets($query, $search = '')
    {
        return $query->whereHas('partner', function($query) use($search) {
            $query->when(in_array('name', $query->getModel()->getFillable()), function($query) use($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            })->when(in_array('company', $query->getModel()->getFillable()), function($query) use($search) {
                $query->where('personnel_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('extension_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('company', 'LIKE', '%' . $search . '%');
            })->when(in_array('first_name', $query->getModel()->getFillable()), function ($query) use ($search) {
                $query->where('first_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('middle_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('last_name', 'LIKE', '%' . $search . '%');
            });     
        });
    }
}
