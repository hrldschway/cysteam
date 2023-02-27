<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankTransaction extends Model
{
    protected $fillable = ['bank_id', 'user_id', 'type', 'description', 'amount', 'bank_date'];

	protected $dates = [
        'bank_date'
    ];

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