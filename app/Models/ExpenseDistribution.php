<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseDistribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_id',
        'account_title_id',
        'particulars',
        'amount'
    ];

    public function scopeSearchExpenseDistributions($query, $search)
    {
        return $query->where(function ($query) use ($search) {
            $query->where('particulars', 'LIKE' , '%' . $search . '%')
                ->orWhere('amount', 'LIKE' , '%' . $search . '%')
                ->orWhereHas('accountTitle', function ($query) use ($search) {
                    $query->where('name', 'LIKE' , '%' . $search . '%');
            });
        });
    }

    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    public function accountTitle()
    {
        return $this->belongsTo(AccountTitle::class);
    }

    public function payableTransaction()
    {
        return $this->morphOne(PayableTransaction::class, 'source');
    }
}
