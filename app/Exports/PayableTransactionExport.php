<?php

namespace App\Exports;

use App\Models\BadOrder;
use App\Models\CancelTransaction;
use App\Models\Disbursement;
use App\Models\Expense;
use App\Models\PayableTransaction;
use App\Models\Payslip;
use App\Models\PayslipDeduction;
use App\Models\PurchaseOrder;
use App\Models\Refund;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PayableTransactionExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private $payableId;

    public function __construct(Request $request)
    {
        $this->payableId = $request->payableId;
    }

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'PayableTransaction.xlsx';

    /**
     * Prepare the item model for querying.
     *
     * @return void
     */
    public function query()
    {
        return PayableTransaction::query()->where('payable_id', $this->payableId);
    }

    public function headings(): array
    {
        return [
            'Partner',
            'Transaction',
            'Particulars',
            'Amount',
            'Balance',
            'Due Date',
            'Created At',
        ];
    }

    protected function getSource($sourceClass) {
        return class_basename($sourceClass);
    }

    public function map($payableTransaction): array
    {
        $partner = $payableTransaction->source->partner 
            ? $payableTransaction->source->partner->name : null;

        switch ($payableTransaction->source_type) {
            case PurchaseOrder::class:
                $transaction = 'Purchase Order (' . $payableTransaction->id . ')';
                $partner = $payableTransaction->source->payableTransaction->source->supplier->name;
                $particulars = $payableTransaction->source->name . '(' . $payableTransaction->source->purchase_order_no .')';
                break;
            case Expense::class:
                $transaction = 'Expense (' . $payableTransaction->id . ')';
                $partner = $payableTransaction->source->supplier->name;
                $particulars = $payableTransaction->source->particulars;
                break;
            case Disbursement::class:
                $transaction = 'Disbursement (' . $payableTransaction->id . ')';
                $particulars = $payableTransaction->source->particulars;
                $partner = $payableTransaction->source->partner->name ?? $payableTransaction->source->partner->fullname;
                break;
            case Refund::class:
                $transaction = 'Refund (' . $payableTransaction->id . ')';
                $partner = $payableTransaction->source->cartItem->cart->customer->company 
                                ? $payableTransaction->source->cartItem->cart->customer->company 
                                : $payableTransaction->source->cartItem->cart->customer->personnel_name;
                $particulars = $payableTransaction->source->remarks;
                break;
            case BadOrder::class:
                $transaction = 'Bad Order (' . $payableTransaction->id . ')';
                $partner = $payableTransaction->source->cartItem->cart->customer->company 
                                ? $payableTransaction->source->cartItem->cart->customer->company 
                                : $payableTransaction->source->cartItem->cart->customer->personnel_name;
                $particulars = $payableTransaction->source->remarks;
                break;
            case CancelTransaction::class:
                $transaction = 'Cancel (' . $payableTransaction->id . ')';
                $particulars = $payableTransaction->reference->source->name . ' (' . $payableTransaction->reference->source->purchase_order_no . ')';

                if ($payableTransaction->reference->source_type == PurchaseOrder::class) {
                    $partner = $payableTransaction->reference->source->payableTransaction->source->supplier->name;
                }
                break;
            case Payslip::class:
                $transaction = 'Payslip (' . $payableTransaction->id . ')';
                $particulars = $payableTransaction->source->payroll->name;
                $partner = $payableTransaction->source->employee->fullname;
                break;

            case PayslipDeduction::class;
                $transaction = 'Payable Deduction (' . $payableTransaction->id . ')';
                $particulars = $payableTransaction->source->particulars;
                $partner = $payableTransaction->payable->partner->name;
        }

        return [
            $partner,
            $transaction,
            $particulars,
            $payableTransaction->amount,
            $payableTransaction->balance,
            $payableTransaction->due_date_at,
            $payableTransaction->created_at,
        ];
    }
}
