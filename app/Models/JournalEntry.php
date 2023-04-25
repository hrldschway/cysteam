<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use HasFactory;

	protected $fillable = [
        'chart_of_account_id',
        'accounting_transaction_id',
        'debit',
        'credit',
    ];

	public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    public function accountingTransaction()
    {
        return $this->belongsTo(AccountingTransaction::class);
    }
}
