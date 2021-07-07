<?php

namespace App\Traits;

use App\Enums\PaymentTerms;
use App\Models\PayableTransaction;
use App\Models\Supplier;
use Carbon\Carbon;

trait PayableTransactionTrait
{
    public function createPayableTransaction($sourceModel, $payableId, $amount, $dueDateAt = null, $remarks = null) 
    {
        $payableTransaction = new PayableTransaction();
        $payableTransaction->payable_id = $payableId;
        $payableTransaction->source_type = get_class($sourceModel);
        $payableTransaction->source_id = $sourceModel->id;

        if ($payableTransaction->source_type == 'App\Models\PurchaseOrder') {
            $payableTransaction->due_date_at = $this->getSupplierDueDate($sourceModel->supplier);
        } else {
            $payableTransaction->due_date_at = $dueDateAt;
        }

        $payableTransaction->amount = $amount;
        $payableTransaction->balance = $payableTransaction->amount;
        $payableTransaction->remarks = $remarks;
        $payableTransaction->save();

        $payableTransaction->payable()->update([
            'balance' => $payableTransaction->payable->balance += $payableTransaction->amount
        ]);
    }

    public function getSupplierDueDate(Supplier $supplier)
    {
        $dueDate = null;

        switch ($supplier->terms) {
            case PaymentTerms::EOM:
                $dueDate = Carbon::now()->endOfMonth()->toDateString();
                break;
            
            case PaymentTerms::NET_7:
                $dueDate = Carbon::now()->addDays(7)->toDateString();
                break;
               
            case PaymentTerms::NET_10:
                $dueDate = Carbon::now()->addDays(10)->toDateString();
                break;
             
            case PaymentTerms::NET_14:
                $dueDate = Carbon::now()->addDays(14)->toDateString();
                break;
            
            case PaymentTerms::NET_15:
                $dueDate = Carbon::now()->addDays(15)->toDateString();
                break;
        
            case PaymentTerms::NET_20:
                $dueDate = Carbon::now()->addDays(20)->toDateString();
                break;
            
            case PaymentTerms::NET_30:
                $dueDate = Carbon::now()->addDays(30)->toDateString();
                break;
            
            case PaymentTerms::NET_60:
                $dueDate = Carbon::now()->addDays(60)->toDateString();
                break;
        
            case PaymentTerms::NET_90:
                $dueDate = Carbon::now()->addDays(90)->toDateString();
                break;
            
            // default:
            //     $dueDate = Carbon::now();
            //     break;
        }

        return $dueDate;
    }
}