<?php

namespace App\Models\Presenters;

use App\Models\BadOrder;
use App\Models\CashAdvanceTransaction;
use App\Models\Disbursement;
use App\Models\EmployeeLoan;
use App\Models\Expense;
use App\Models\PurchaseOrder;
use App\Models\Refund;

trait PayableTransactionPresenter
{
    public function getParticularsAttribute(): ?string
    {
        $particulars = null;
        switch ($this->source_type) {
            case BadOrder::class:
                $particulars = object_get($this->source, 'remarks');
                break;
            case Refund::class:
                $particulars = object_get($this->source, 'remarks');
                break;
            case Expense::class:
                $particulars = object_get($this->source, 'particulars');
                break;
            case Disbursement::class:
                $particulars = object_get($this->source, 'particulars');
                break;
            case PurchaseOrder::class:
                $particulars = object_get($this->source, 'name') . ' (' .
                    object_get($this->source, 'purchase_order_no') . ')';
                break;
            case EmployeeLoan::class:
                $particulars = object_get($this->source, 'title');
                break;
            case CashAdvanceTransaction::class:
                $particulars = object_get($this->source, 'description');
                break;
            default:
                $particulars = object_get($this->source, 'particulars');
                break;
        }
        return $particulars;
    }
}
