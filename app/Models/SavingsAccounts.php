<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavingsAccounts extends Model
{
    use HasFactory;

    protected $table = 'savings_accounts';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'user_id',
        'borrower_id',
        'customer_id',
        'type_id',
        'account_number',
        'opening_date',
        'current_balance',
        'status',
    ];

    protected $casts = [
        'opening_date' => 'datetime',
        'current_balance' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

	public function borrower()
    {
        return $this->belongsTo(Borrower::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function accountType()
    {
        return $this->belongsTo(SavingsAccountType::class, 'type_id');
    }
    
    public function transactions()
    {
        return $this->hasMany(SavingsTransaction::class, 'savings_accounts_id');
    }

    public function hasSufficientFunds($amount)
    {
        return $this->current_balance >= $amount;
    }

    public function wouldGoBelowMinBalance($amount)
    {
        $minBalance = $this->accountType->minimum_balance ?? 0;
        return ($this->current_balance - $amount) < $minBalance;
    }

    public function getMaxWithdrawalAmount()
    {
        $minBalance = $this->accountType->minimum_balance ?? 0;
        $maxAmount = $this->current_balance - $minBalance;

        if ($this->borrower) {
            $hasActiveLoan = $this->borrower->loans()
                ->whereIn('status', ['active', 'past_due'])
                ->where('balance', '>', 0)
                ->exists();

            if ($hasActiveLoan) {
                $maxAmount = min($maxAmount, $this->current_balance * 0.5);
            }
        }

        return max(0, $maxAmount);
    }

    // Get the owner's name (either from customer or borrower)
    public function getOwnerNameAttribute()
    {
        if ($this->customer) {
            return $this->customer->name;
        } elseif ($this->borrower && $this->borrower->customer) {
            return $this->borrower->customer->name;
        }
        
        return 'No Owner';
    }

    /**
     * Get the associated customer, whether direct or via borrower
     *
     * @return \App\Models\Customer|null
     */
    public function getCustomerAttribute()
    {
        return $this->customer()->first() ?? 
               ($this->borrower && $this->borrower->customer ? $this->borrower->customer : null);
    }
}
