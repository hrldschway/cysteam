<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanFund extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'user_id',
        'total_amount',
        'available_amount',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'total_amount' => 'decimal:2',
        'available_amount' => 'decimal:2',
    ];

    /**
     * Get the user that manages the loan fund.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the transactions for the loan fund.
     */
    public function transactions()
    {
        return $this->hasMany(LoanFundTransaction::class);
    }
    
    /**
     * Get the loans funded by this loan fund.
     * Note: Implement this relationship once you create a relationship between loans and funds.
     */
    // public function loans()
    // {
    //     return $this->hasMany(Loan::class);
    // }
}
