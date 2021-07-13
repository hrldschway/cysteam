<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseDistribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_id',
        'chart_of_account_id',
        'particulars',
        'amount'
    ];

    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }
}
