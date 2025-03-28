<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanFundTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'loan_fund_id',
		'collection_transaction_id',
		'loan_id',
        'user_id',
        'type',
        'amount',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Get the loan fund that owns the transaction.
     */
    public function loanFund()
    {
        return $this->belongsTo(LoanFund::class);
    }

    /**
     * Get the user that performed the transaction.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include credit transactions.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCredits($query)
    {
        return $query->where('type', 'credit');
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function collectionTransactions()
    {
        return $this->hasMany(CollectionTransaction::class);
    }

    /**
     * Scope a query to only include debit transactions.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDebits($query)
    {
        return $query->where('type', 'debit');
    }
}
