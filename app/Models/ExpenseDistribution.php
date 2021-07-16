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

    public function scopeSearchExpenseDistributions($query, $search)
    {
        return $query->where(function ($query) use ($search) {
            $query->where('particulars', 'LIKE' , '%' . $search . '%')
                ->orWhere('amount', 'LIKE' , '%' . $search . '%')
                ->orWhereHas('chartOfAccount', function ($query) use ($search) {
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

    public function payableTransaction()
    {
        return $this->morphOne(PayableTransaction::class, 'source');
    }
}
