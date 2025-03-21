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
        'user_id',
        'savings_accounts_id',
        'transaction_type',
        'amount',
        'transaction_date'
    ];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with SavingsAccount
    public function savingsAccount()
    {
        return $this->belongsTo(SavingsAccounts::class, 'savings_accounts_id');
    }
}
