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
        'type_id',
        'account_number',
        'opening_date',
        'current_balance',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function accountType()
    {
        return $this->belongsTo(SavingsAccountType::class);
    }
}
