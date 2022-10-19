<?php

namespace App\Traits;

use App\Enums\PaymentTerms;
use App\Models\CancelTransaction;
use App\Models\CashAdvance;
use App\Models\Disbursement;
use App\Models\Expense;
use App\Models\PayableTransaction;
use App\Models\Payable;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

trait PayableTransactionTrait
{
    public function createPayableTransaction($sourceModel, $payableId, $amount, $type, $dueDateAt = null, $remarks = null, $referenceId = null, $invoiceAt = null, $invoiceNo = null)
    {
        try {
            DB::beginTransaction();
            $payable = Payable::find($payableId);
            $payableTransaction = new PayableTransaction();
            $payableTransaction->payable_id = $payable->id;
            $payableTransaction->source_type = get_class($sourceModel);
            $payableTransaction->source_id = $sourceModel->id;
            $payableTransaction->due_date_at = $dueDateAt;

            if ($payableTransaction->source_type == PurchaseOrder::class) {
                $payableTransaction->due_date_at = $this->getSupplierDueDate($sourceModel->supplier);
            }

            $payableTransaction->amount = $amount;
            $payableTransaction->balance = $payableTransaction->amount; // Todo: update payable transaction balance

            if (
                $payableTransaction->source_type == Disbursement::class
                || $payableTransaction->source_type == CancelTransaction::class
                || ($payableTransaction->source_type == Expense::class && $sourceModel->is_paid == true)
            ) {
                $payableTransaction->balance = 0;
            }

            $payableTransaction->type = $type;
            $payableTransaction->remarks = $remarks;
            $payableTransaction->reference_id = $referenceId; // PayableTransaction id
            $payableTransaction->invoice_at = $invoiceAt;
            $payableTransaction->invoice_number = $invoiceNo;
            $payableTransaction->save();

            $add = PayableTransaction::where('payable_id', $payableTransaction->payable_id)->where('type', 'add')->get();
            $payment = PayableTransaction::where('payable_id', $payableTransaction->payable_id)->where('type', 'payment')->get();
            $cancel = PayableTransaction::where('payable_id', $payableTransaction->payable_id)->where('type', 'cancel')->get();
            $payableBalance = $add->sum('amount') - ($payment->sum('amount') + $cancel->sum('amount'));

            $payable->balance = $payableBalance;

            switch ($payableTransaction->source_type) {
                case CashAdvance::class:
                    $payable->balance = $payable->payableTransactions()->select('SUM(balance) as balance')->sum('balance');
                    break;
                case Disbursement::class:
                    $payable->last_payment = $amount;
                    $payable->last_payment_at = now();
                    break;
                case Expense::class:
                    $payable->balance = $payable->payableTransactions()->select('SUM(balance) as balance')->sum('balance');
                    break;
            }

            $payable->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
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

            default:
                $dueDate = Carbon::now()->toDateString();
        }

        return $dueDate;
    }
}
