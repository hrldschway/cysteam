<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SystemBankTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'bank_transaction_id',
        'source_id',
        'source_type',
        'total',
        'user_id'
    ];

    public function bankTransaction()
    {
        return $this->belongsTo(BankTransaction::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
