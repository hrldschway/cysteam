<?php

namespace App\Exports;

use App\Models\AccountPayable;
use App\Models\Disbursement;
use App\Models\ExpenseDistribution;
use App\Models\PayableTransaction;
use App\Models\PurchaseOrder;
use Maatwebsite\Excel\Concerns\FromCollection;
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
            case AccountPayable::class:
                $transaction = 'Account Payable (' . $payableTransaction->id . ')';
                break;
            case PurchaseOrder::class:
                $transaction = 'Purchase Order (' . $payableTransaction->id . ')';
                $partner = $payableTransaction->source->payableTransaction->source->supplier->name;
                break;
            case ExpenseDistribution::class:
                $transaction = 'Expense (' . $payableTransaction->id . ')';
                $partner = $payableTransaction->source->expense->supplier->name;
                break;
            case Disbursement::class:
                $transaction = 'Disbursement (' . $payableTransaction->id . ')';
                break;
        }

        return [
            $partner,
            $transaction,
            $payableTransaction->amount,
            $payableTransaction->balance,
            $payableTransaction->due_date_at,
            $payableTransaction->created_at,
        ];
    }
}
