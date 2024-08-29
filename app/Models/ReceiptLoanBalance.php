<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiptLoanBalance extends Model
{
    use HasFactory;

	/**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'receipt_loan_balances';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'collection_transaction_id',
        'loan_id',
		'reference',
		'transaction_code',
        'principal_amount',
        'interest_amount',
        'vat_amount',
        'penalty_amount',
        'principal_balance',
        'interest_balance',
        'vat_balance',
        'penalty_balance',
    ];

    /**
     * Get the loan associated with the receipt loan balance.
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * Get the collection transaction associated with the receipt loan balance.
     */
    public function collectionTransaction()
    {
        return $this->belongsTo(CollectionTransaction::class, 'collection_transaction_id');
    }
}
