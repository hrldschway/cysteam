<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    use HasFactory;

    protected $fillables = [
        'borrower_id',
		'name',
		'chart_of_account_id',
		'address',
		'card_number',
		'account_number',
		'account_type',
		'pin_number'
    ];

    public function scopeSearchBanks($query, $search = '')
    {
        return $query->where(function($query) use($search) {
            $query->where('banks.name', 'LIKE', '%' . $search . '%');
            $query->orWhere('banks.address', 'LIKE', '%' . $search . '%');
            $query->orWhere('banks.card_number', 'LIKE', '%' . $search . '%');
            $query->orWhere('banks.account_number', 'LIKE', '%' . $search . '%');
            $query->orWhereHas('chartOfAccount', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'LIKE', '%' . $search . '%');
                    $query->orWhere('name', 'LIKE', '%' . $search . '%');
                });
            });
        });
    }

    public function bankTransactions()
    {
        return $this->hasMany(BankTransaction::class);
    }

    public function borrower()
    {
        return $this->belongsTo(Borrower::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }
}
