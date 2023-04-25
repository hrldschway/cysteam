<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ChartOfAccount extends Model
{
    use HasFactory, SoftDeletes, Loggable;

    protected $fillable = [
        'parent_id',
        'name',
        'code',
        'account_type',
		'type',
		'balance',
        'financial_statement_classification',
        'notes_classification',
        'account_number',
        'module',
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

    public function expenseDistribution()
    {
        return $this->hasMany(ExpenseDistribution::class);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
}
