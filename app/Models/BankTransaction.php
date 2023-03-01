<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankTransaction extends Model
{
    protected $fillable = [
        'bank_id', 
        'user_id', 
        'type', 
        'description', 
        'amount', 
        'bank_date',
        'remarks'
    ];

	protected $dates = [
        'bank_date'
    ];

    public function scopeSearchBankTransactions($query, $search = '')
    {
        return $query->where(function($query) use($search) {
            $query->where('description', 'LIKE', '%' . $search . '%');
            $query->orWhere('amount', 'LIKE', '%' . $search . '%');
            $query->orWhere('bank_date', 'LIKE', '%' . $search . '%');
            $query->orWhere('type', 'LIKE', '%' . $search . '%');
            $query->orWhere('remarks', 'LIKE', '%' . $search . '%');
        });
    }

	public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

	public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeDebits($query)
    {
        return $query->where('type', 'debit');
    }

    public function scopeCredits($query)
    {
        return $query->where('type', 'credit');
    }

    public function isDebit()
    {
        return $this->type === 'debit';
    }

    public function isCredit()
    {
        return $this->type === 'credit';
    }
}