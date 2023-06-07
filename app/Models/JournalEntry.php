<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use HasFactory;

	protected $fillable = [
		'chart_of_account_id',
        'transaction_date',
        'user_id',
        'source_id',
        'source_type',
		'partner_id',
        'partner_type',
        'description',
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

    public function source()
    {
        return $this->morphTo();
    }

    public function partner()
    {
        return $this->morphTo();
    }
}
