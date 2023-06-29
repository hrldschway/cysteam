<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankTransaction extends Model
{
    protected $fillable = [
        'bank_id', 
        'source_id', 
        'source_type', 
        'source_amount', 
        'linked_by', 
        'user_id', 
        'type', 
        'description', 
        'amount', 
        'bank_date',
        'remarks'
    ];

    public function scopeSearchBankTransactions($query, $search = '')
    {
        return $query->where(function($query) use($search) {
            $query->where('description', 'LIKE', '%' . $search . '%')
                ->orWhere('amount', 'LIKE', '%' . $search . '%')
                    ->orWhere('bank_date', 'LIKE', '%' . $search . '%')
                        ->orWhere('type', 'LIKE', '%' . $search . '%')
                            ->orWhere('remarks', 'LIKE', '%' . $search . '%');
        })->orWhereHas('bank', function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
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

    public function source()
    {
        return $this->morphTo('source');
    }
}