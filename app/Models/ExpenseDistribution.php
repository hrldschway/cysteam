<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ExpenseDistribution extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'expense_id',
        'account_title_id',
        'particulars',
        'description',
        'quantity',
        'unit_price',
        'amount',
        'expense_at'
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

    public function scopeFilterByDate($query, $filter = null)
    {
        switch ($filter) {
            case "today":
                $query->whereDate('expense_at', Carbon::now());
                break;
            case "range":
                $query->whereDate('expense_at', '>=', request()->start)
                    ->whereDate('expense_at', '<=', request()->end);
                break;
            case "currentMonth":
                $query->whereMonth('expense_at', Carbon::now()->month);
                break;
            case "thisYear":
                $query->whereYear('expense_at', Carbon::now()->year);
                break;
            default:
                $query->whereMonth('expense_at', Carbon::now()->month);
                break;
        }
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
