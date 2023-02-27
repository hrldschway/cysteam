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
		'address',
		'card_number',
		'account_number',
		'account_type',
		'pin_number'
    ];

    public function scopeSearchBanks($query, $search = '')
    {
        return $query->where(function($query) use($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
            $query->orWhere('address', 'LIKE', '%' . $search . '%');
            $query->orWhere('card_number', 'LIKE', '%' . $search . '%');
            $query->orWhere('account_number', 'LIKE', '%' . $search . '%');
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
}
