<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CashflowTemplate extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'description',
        'start_date',
        'end_date',
        'beginning_balance',
        'projected_sales',
        'projected_expenses',
        'has_carts',
        'has_account_receivables',
        'has_collection_transactions',
        'has_advance_cash_in_projections',
        'has_expenses',
        'has_purchase_orders',
        'has_bad_orders',
        'has_sales_returns',
        'has_inventory_withdrawals',
        'has_payable_transactions',
        'has_disbursements',
        'has_released_loans',
        'has_for_release_loans',
        'has_advance_cash_out_projections',
        'has_projected_sales_depleted_inventory',
        'days_for_projected_sales',
        'has_projected_inventory_withdrawal_credit_memo',
        'has_projected_inventory_withdrawal',
        'has_inventory',
        'has_projected_inventory_purchases',
    ];

    public function scopeSearchCashflowTemplates($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->where('description', 'LIKE', '%' . $search . '%');
        });
    }

    public function advanceCashflowProjections()
    {
        return $this->hasMany(AdvanceCashflowProjection::class);
    }

    public function purchaseInventoryProjections()
    {
        return $this->hasMany(PurchaseInventoryProjection::class);
    }

    public function projectedInventoryWithdrawals()
    {
        return $this->hasMany(ProjectedInventoryWithdrawal::class);
    }
}
