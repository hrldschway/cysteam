<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountingGeneralLedger extends Model
{
    use HasFactory;

	protected $guarded = [];

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    public function accountingTransaction()
    {
        return $this->belongsTo(AccountingTransaction::class);
    }
}
