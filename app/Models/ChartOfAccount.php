<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChartOfAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'parent_id',
        'account_type',
        'name',
        'code',
        'description',
        'is_locked',
        'is_archived',
		'balance',
        'module',
    ];

    public function parent()
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id', 'id');
    }

    public function scopeSearchChartOfAccounts($query, $search = '')
    {
        return $query->where('name', 'LIKE', '%' . $search . '%')
                ->orWhere('code', 'LIKE', '%' . $search . '%')
                    ->orWhere('description', 'LIKE', '%' . $search . '%');
    }

    public function expenseDistribution()
    {
        return $this->hasMany(ExpenseDistribution::class);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function suppliers()
    {
        return $this->hasMany(Supplier::class);
    }

    public function manualJournalEntries()
    {
        return $this->hasMany(ManualJournalEntry::class);
    }

    public function payableVoucherTransactions()
    {
        return $this->hasMany(PayableVoucherTransaction::class);
    }

    public function banks()
    {
        return $this->hasMany(Bank::class);
    }
}
