<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavingsTransaction extends Model
{
    use HasFactory;

    protected $table = 'savings_transactions';
    
    // No created_at or updated_at columns in our migration
    public $timestamps = false;
    
    protected $fillable = [
        'savings_accounts_id',  // Ensure this matches the database column name exactly
        'transaction_type',
        'amount',
        'description',
        'reference_number',
        'transaction_date',
        'previous_balance',
        'new_balance',
        'user_id',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'amount' => 'decimal:2',
        'previous_balance' => 'decimal:2',
        'new_balance' => 'decimal:2',
    ];

    /**
     * Get the savings account associated with the transaction.
     */
    public function savingsAccount()
    {
        return $this->belongsTo(SavingsAccounts::class, 'savings_accounts_id');
    }

    /**
     * Get the user who performed the transaction.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
