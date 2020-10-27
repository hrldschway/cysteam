<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_category_id',
        'user_id',
        'operating_expense',
        'payee',
        'amount',
        'date_expense'
    ];

    public function expenseCategory()
    {
        return $this->belongsTo(ExpenseCategory::class);
    }

    public function scopeSearchExpenses($query, $searchQuery)
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('operating_expense', $searchQuery)
                ->orWhere('payee', $searchQuery)
                ->orWhere('amount', $searchQuery)
                ->orWhereHas('expenseCategory', function ($query) use ($searchQuery) {
                    $query->where('title', 'LIKE', '%' . $searchQuery . '%');
                });
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor for amount attribute.
     * 
     * @return void
     */
    public function getAmountAttribute($value)
    {
        if (!strpos(request()->route()->getName(), 'edit') !== false) {
            return 'PHP ' . number_format($value, 2);
        }

        return $value;
    }

    /**
     * Accessor for date expense attribute.
     * 
     * @return void
     */
    public function getDateExpenseAttribute($value)
    {
        if (!strpos(request()->route()->getName(), 'edit') !== false) {
            return date('F j, Y', strtotime($value));
        }

        return $value;
    }
}
