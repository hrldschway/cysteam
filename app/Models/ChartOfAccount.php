<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChartOfAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'code',
        'is_payable'
    ];

    public function parent()
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id');
    }

    public function childrens()
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id', 'id');
    }

    public function scopeSearchChartOfAccounts($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                    ->OrWhere('code', 'LIKE', '%' . $searchQuery . '%');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function expenseDistribution()
    {
        return $this->hasMany(ExpenseDistribution::class);
    }
}
